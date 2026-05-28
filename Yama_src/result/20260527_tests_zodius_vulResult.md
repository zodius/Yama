# Vulnerability Report From Yama

Date: 2026-05-27 22:34:46  (UTC+8)

Project: tests_zodius

Analysis time: 0.016

# 0x01 Summary

\[Note\] There may be duplicate results.

Total number of vulnerabilities: **5**

XSS: 2

SQLI: 1

CE: 1

FI: 1

# 0x02 XSS

FilePath:  [/Yama/tests_zodius/05_xss_echo.php](/Yama/tests_zodius/05_xss_echo.php)

VulChains: 
```
([/Yama/tests_zodius/05_xss_echo.php].main)_Line_3
->([/Yama/tests_zodius/05_xss_echo.php].main)_Line_4
```

***
FilePath:  [/Yama/tests_zodius/15_multi_hop_concat.php](/Yama/tests_zodius/15_multi_hop_concat.php)

VulChains: 
```
([/Yama/tests_zodius/15_multi_hop_concat.php].main)_Line_3
->([/Yama/tests_zodius/15_multi_hop_concat.php].main)_Line_4
->([/Yama/tests_zodius/15_multi_hop_concat.php].main)_Line_5
->([/Yama/tests_zodius/15_multi_hop_concat.php].main)_Line_6
->([/Yama/tests_zodius/15_multi_hop_concat.php].main)_Line_7
```

***
# 0x03 SQLI

FilePath:  [/Yama/tests_zodius/01_sqli_direct.php](/Yama/tests_zodius/01_sqli_direct.php)

VulChains: 
```
([/Yama/tests_zodius/01_sqli_direct.php].main)_Line_3
->([/Yama/tests_zodius/01_sqli_direct.php].main)_Line_5
->([/Yama/tests_zodius/01_sqli_direct.php].main)_Line_5_FCALL
```

***
# 0x04 CE

FilePath:  [/Yama/tests_zodius/12_eval_codeinjection.php](/Yama/tests_zodius/12_eval_codeinjection.php)

VulChains: 
```
([/Yama/tests_zodius/12_eval_codeinjection.php].main)_Line_3
->([/Yama/tests_zodius/12_eval_codeinjection.php].main)_Line_4
```

***
# 0x05 FI

FilePath:  [/Yama/tests_zodius/13_file_include.php](/Yama/tests_zodius/13_file_include.php)

VulChains: 
```
([/Yama/tests_zodius/13_file_include.php].main)_Line_3
->([/Yama/tests_zodius/13_file_include.php].main)_Line_4
```

***
