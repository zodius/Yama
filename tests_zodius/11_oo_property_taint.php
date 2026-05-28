<?php
// Expect: SQLI positive — context-sensitive over class instances
class UserRepo {
    public $db;
    public function __construct($db) { $this->db = $db; }
    public function find($id) {
        return mysqli_query($this->db, "SELECT * FROM users WHERE id=" . $id);
    }
}

$db = mysqli_connect('localhost', 'root', '', 'test');
$repo = new UserRepo($db);
$repo->find($_GET['id']);
