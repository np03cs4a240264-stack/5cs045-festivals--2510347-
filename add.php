<?php

require_once "connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $festivals = $_POST['festival_name'];
    $days = $_POST['days'];
    $stmt = $conn->prepare(
        "INSERT INTO festivals (festival_name, days) VALUES (dashain, tihar)"
    );

    $stmt->execute([$festival_name, $days]);

    header("Location: index.php");
    exit;

}

?>