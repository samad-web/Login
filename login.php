<?php

$host = "localhost";
$dbname = "log";
$username = "root";
$password  = "";

$conn = new mysqli($host, $username, $password, $dbname);


if ($conn->connect_error) {
    die("connection" . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phno = trim($_POST['phno']);
    $pass = trim($_POST['pas']);
    $stmt = $conn->prepare("INSERT INTO login(name,email,phno,pas) VALUES (?,?,?,?)");
    $stmt->bind_param("ssis", $name, $email, $phno,$pass);
    if ($stmt->execute()) {
        echo "<div><h1 style="text-align:center";>Successfully submitted!</h1></div>";
    } else {
        echo "failed" . $conn->connect_error;
    }
    $stmt->close();
}

$conn->close();
?>
