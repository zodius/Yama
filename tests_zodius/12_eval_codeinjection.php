<?php
// Expect: CE positive — eval is a code-execution sink
$code = $_POST['code'];
eval($code);
