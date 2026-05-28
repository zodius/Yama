<?php
// Expect: SQLI positive — taint flows through helper function (context-sensitive test)
function buildQuery($input) {
    return "SELECT * FROM logs WHERE msg='" . $input . "'";
}

$msg = $_GET['msg'];
$q = buildQuery($msg);
$conn = mysqli_connect('localhost', 'root', '', 'test');
mysqli_query($conn, $q);
