<?php
// Expect: FI positive — dynamic include with user input
$page = $_GET['page'];
include $page . ".php";
