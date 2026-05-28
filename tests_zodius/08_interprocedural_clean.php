<?php
// Expect: NEGATIVE — helper sanitizes; should NOT trigger
function clean($s) {
    return intval($s);
}

$id = $_GET['id'];
$safe = clean($id);
$conn = mysqli_connect('localhost', 'root', '', 'test');
mysqli_query($conn, "SELECT * FROM users WHERE id=" . $safe);
