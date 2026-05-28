<?php
// Expect: NEGATIVE (path-sensitive) — the only branch that reaches the sink also overwrites $cmd with a literal.
// On all paths reaching system(), $cmd is constant "ls".
$cmd = $_GET['c'];
if (true) {
    $cmd = "ls";
}
system($cmd);
