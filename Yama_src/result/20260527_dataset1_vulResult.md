# Vulnerability Report From Yama

Date: 2026-05-27 20:04:56  (UTC+8)

Project: dataset1

Analysis time: 0.019

# 0x01 Summary

\[Note\] There may be duplicate results.

Total number of vulnerabilities: **5**

XSS: 5

# 0x02 XSS

FilePath:  [/Yama/Yama_datasets/dataset1/dataset1/flow-sensitivities/flowsensitive.php](/Yama/Yama_datasets/dataset1/dataset1/flow-sensitivities/flowsensitive.php)

VulChains: 
```
([/Yama/Yama_datasets/dataset1/dataset1/flow-sensitivities/flowsensitive.php].main)_Line_8
->([/Yama/Yama_datasets/dataset1/dataset1/flow-sensitivities/flowsensitive.php].main)_Line_12
```

***
FilePath:  [/Yama/Yama_datasets/dataset1/dataset1/flow-sensitivities/normal.php](/Yama/Yama_datasets/dataset1/dataset1/flow-sensitivities/normal.php)

VulChains: 
```
([/Yama/Yama_datasets/dataset1/dataset1/flow-sensitivities/normal.php].main)_Line_8
->([/Yama/Yama_datasets/dataset1/dataset1/flow-sensitivities/normal.php].main)_Line_10
```

***
FilePath:  [/Yama/Yama_datasets/dataset1/dataset1/include/include-concat.php](/Yama/Yama_datasets/dataset1/dataset1/include/include-concat.php)

VulChains: 
```
([/Yama/Yama_datasets/dataset1/dataset1/include_lib/vulCon.php].main)_Line_2
->([/Yama/Yama_datasets/dataset1/dataset1/include_lib/vulCon.php].main)_Line_3
```

***
FilePath:  [/Yama/Yama_datasets/dataset1/dataset1/include/include-dym.php](/Yama/Yama_datasets/dataset1/dataset1/include/include-dym.php)

VulChains: 
```
([/Yama/Yama_datasets/dataset1/dataset1/include_lib/vulDym.php].main)_Line_2
->([/Yama/Yama_datasets/dataset1/dataset1/include_lib/vulDym.php].main)_Line_3
```

***
FilePath:  [/Yama/Yama_datasets/dataset1/dataset1/include/include-normal.php](/Yama/Yama_datasets/dataset1/dataset1/include/include-normal.php)

VulChains: 
```
([/Yama/Yama_datasets/dataset1/dataset1/include_lib/vul.php].main)_Line_2
->([/Yama/Yama_datasets/dataset1/dataset1/include_lib/vul.php].main)_Line_3
```

***
