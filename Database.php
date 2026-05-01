<?php
class Database {

    public function connect() {
        $conn = new mysqli(
            "sql100.infinityfree.com",
            "if0_41765296",
            "e6wCKPDKf2",
            "if0_41765296_smartorder_db"
        );

        if ($conn->connect_error) {
            die("Database Connection Failed: " . $conn->connect_error);
        }

        return $conn;
    }
}
?>