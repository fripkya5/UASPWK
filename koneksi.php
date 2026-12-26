<?php
    $conn = new mysqli("127.0.0.1", "root", "", "smk1suwawa", 3307);
    if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
    }
?>