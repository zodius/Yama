<?php
// Expect: NEGATIVE — escapeshellarg should be recognized as sanitizer
$cmd = $_POST['cmd'];
$safe = escapeshellarg($cmd);
system("ping -c 1 " . $safe);
