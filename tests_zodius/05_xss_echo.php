<?php
// Expect: XSS positive (echo opcode is a sink)
$name = $_GET['name'];
echo "Hello, " . $name;
