<?php
// Expect: SQLI positive
$id = $_GET['id'];
$conn = mysqli_connect('localhost', 'root', '', 'test');
$res = mysqli_query($conn, "SELECT * FROM users WHERE id=" . $id);
