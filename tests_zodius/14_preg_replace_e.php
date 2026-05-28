<?php
// Expect: CE positive — preg_replace with /e modifier executes the replacement as PHP code (PHP <= 7)
$input = $_GET['x'];
echo preg_replace('/(.+)/e', 'strtoupper("\\1")', $input);
