<?php
// Expect: CE (command injection) positive
$cmd = $_POST['cmd'];
system("ping -c 1 " . $cmd);
