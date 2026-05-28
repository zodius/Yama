<?php
// Expect: NEGATIVE — htmlspecialchars is a standard XSS sanitizer
$name = $_GET['name'];
$safe = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
echo "Hello, " . $safe;
