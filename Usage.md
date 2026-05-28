# Yama 手動執行指南（Docker）

本文件紀錄如何在不污染本機環境的前提下，用 Docker 跑起 Yama 做 PHP taint-style 靜態分析。

## 0. 先決條件

- Docker 已安裝（已在 Docker 29.x 驗證）
- 約 1 GB 影像空間 + 4 GB RAM 給 PHP 分析程序
- 本 repo 已 clone 到本機

## 1. 環境組成

Yama 在原作者環境是 Windows + WAMP + PHP 8.0.25 + 三個擴充：

- `vld 0.18.0` — 從 PHP 抽 opcode（Yama 的分析輸入）
- `parallel` — 多執行緒抽 opcode（**需要 PHP ZTS 版本**）
- `xdebug` — 除錯用，本流程關閉

容器化採用 `php:8.0.30-zts-bullseye`（最近的 ZTS 版本；0.25 沒有 ZTS 預設映像）。

## 2. 對原始碼的一次性修改

`Yama_src/yama.php` 第 78-80 行硬編碼了 Windows 的 PHP 路徑：

```php
@system('E:\env\wamp\bin\php\php7.4.0\php.exe .\parallel\getOpcodes.php -t=' . $targetProject);
```

已改為（容器內可移植版本）：

```php
$parallelPhp = getenv('YAMA_PARALLEL_PHP') ?: 'php';
@system($parallelPhp . ' ' . __DIR__ . '/parallel/getOpcodes.php -t=' . escapeshellarg($targetProject));
```

要在 Windows 還原原行為時，設 `YAMA_PARALLEL_PHP=E:\env\wamp\bin\php\php7.4.0\php.exe` 環境變數即可，不必再改程式碼。

## 3. Build Docker Image

從 repo root：

```bash
docker build -t yama:latest .
```

首次建置約 3~5 分鐘（vld / parallel / xdebug 都會走 PECL 編譯）。

驗證擴充：

```bash
docker run --rm yama:latest php -m | grep -iE "vld|parallel|xdebug"
# 預期輸出: parallel, vld, xdebug, Xdebug
```

## 4. 執行分析

### 通用樣板

```bash
docker run --rm -v /Users/zodius/code/Yama:/Yama -w /Yama/Yama_src yama:latest \
  php yama.php -t=<container 內的目標路徑> -e=true -v=true
```

關鍵旗標：

| 旗標 | 預期意義 | 實際預設 | 備註 |
|------|---------|---------|------|
| `-t` | 目標 app 路徑 | `./exampleCms` | **必填**；目錄不存在會直接退出 |
| `-e=true` | 抽 opcode | **預設 false**（與 README 寫的相反）| 首次或目標路徑改變時要加。已抽過的 `.opcode` 檔會 cache 在源目錄旁 |
| `-v=true` | 顯示每個檔案進度 | false | debug 進度時打開 |
| `-d=true` | 列印 debug 訊息 | false | 大量輸出，搭配單一檔案使用 |
| `-c=true` | 為每個檔案存 cfg.dot | false | 需要看 control flow graph 時用 |
| `-p=true` | 產出 PDF 報告 | false | 需另裝 Pandoc |
| `-o=<dir>` | 報告輸出目錄 | `./result` | |

### 範例：dataset1（最小驗證集，29 個檔）

```bash
docker run --rm -v /Users/zodius/code/Yama:/Yama -w /Yama/Yama_src yama:latest \
  php yama.php -t=/Yama/Yama_datasets/dataset1/dataset1 -e=true -v=true
```

### 範例：DVWA-1.9（真實 app，332 個檔，約 25 秒）

```bash
docker run --rm -v /Users/zodius/code/Yama:/Yama -w /Yama/Yama_src yama:latest \
  php yama.php -t=/Yama/Yama_src/app/DVWA-1.9 -e=true -v=true
```

### 範例：自製測試集

```bash
docker run --rm -v /Users/zodius/code/Yama:/Yama -w /Yama/Yama_src yama:latest \
  php yama.php -t=/Yama/tests_zodius -e=true -v=true
```

### 範例：dataset2 三類挑戰

```bash
for c in C1_type_inference C2_Dynamic_nature C3_Buil-in_func; do
  docker run --rm -v /Users/zodius/code/Yama:/Yama -w /Yama/Yama_src yama:latest \
    php yama.php -t=/Yama/Yama_datasets/dataset2/$c -e=true
done
```

## 5. 報告位置

- `Yama_src/result/YYYYMMDD_<target>_vulResult.md` — 漏洞清單（Markdown），每筆含 `FilePath` 與 `VulChains`（line→line→sink 的傳播鏈）
- `Yama_src/result/YYYYMMDD_<target>_errorReport.txt` — 分析過程中拋出的例外（每檔一筆）
- `Yama_src/result/YYYYMMDD_<target>.ser` — 序列化的 `IncludeAnalyzer` + `Report` 物件，可給後續工具讀
- 目標目錄下會殘留 `*.opcode` 與 `*.serialization` 兩種中間檔

## 6. 重新跑時的清理

若目標路徑換過機器或從別人的環境拿來，舊的 `.opcode` 裡會內嵌絕對路徑（例：`E:\AAA...`），會讓報告路徑錯亂。先清掉：

```bash
find <target> -name "*.opcode" -delete
find <target> -name "*.serialization" -delete
# 再加 -e=true 重新抽
```

## 7. 偵測能力的隱性陷阱

實測下列限制，使用時務必留意：

1. **`ZEND_DO_ICALL`（opcode 129）未被處理**
   PHP 編譯器對「編譯期就確定是內建函式」的呼叫（`system`、`exec`、`shell_exec`、`passthru`、`preg_replace`、`array_walk`…）會發 `DO_ICALL` 而非 `DO_FCALL`。Yama 在 `Yama_src/parse/opcodeParse.php` 只有 `case ZEND_DO_FCALL`，沒有 `case ZEND_DO_ICALL` —— 這類 sink **整批漏報**。
   - DVWA 的 `mysqli_query` 之所以被報出，是因為本 Docker 沒裝 mysqli 擴充，編譯器只好 fallback 到 `DO_FCALL`。**如果分析端 PHP 裝了對應擴充，連 `mysqli_query` 也會漏報**。
   - 修法草案：在 `case ZEND_DO_FCALL` 同一處 fallthrough `case ZEND_DO_ICALL: case ZEND_DO_FCALL_BY_NAME:`。

2. **`echo` / `eval` / `include` 走 opcode 層**
   這些走 `ZEND_ECHO` / `ZEND_INCLUDE_OR_EVAL`，不受 (1) 影響，偵測穩定。

3. **跨檔 XSS 可能漏**
   DVWA `xss_r/source/low.php` 只把資料塞進 `$html`，由呼叫方 echo —— Yama 偵測不到。
   實務上要分析 reflected XSS 時，記得指向「真正呼叫 echo 的入口檔」。

4. **`-e` 旗標預設**
   README 寫 default true，但程式碼是 default false。首次跑請務必 `-e=true`。

## 8. 一頁速查

```bash
# 建 image（一次）
docker build -t yama:latest .

# 跑（每次）
docker run --rm \
  -v /Users/zodius/code/Yama:/Yama \
  -w /Yama/Yama_src \
  yama:latest \
  php yama.php -t=<container 內目標路徑> -e=true -v=true

# 看結果
ls Yama_src/result/
```
