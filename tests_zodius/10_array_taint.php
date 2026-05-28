<?php
// Expect: CE positive — taint propagates via array element
$input = $_REQUEST;
$cmd = $input['cmd'];
shell_exec($cmd);
