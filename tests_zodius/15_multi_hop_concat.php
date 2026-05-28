<?php
// Expect: XSS positive — multi-step variable rewriting before sink
$a = $_COOKIE['session_note'];
$b = "[note] " . $a;
$c = $b;
$d = $c . "!";
echo $d;
