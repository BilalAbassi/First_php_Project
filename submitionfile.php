<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    try {
        if (empty($name) || empty($email)) {

            throw new Exception(" Please fill in all fields!");
        }
        require_once 'dbconfig.php';
        // query will run from this 
        $query = "INSERT INTO emloyees (name,email) VALUES (?,?);";
        $statment = $conn->prepare($query);
        $statment->execute([$name, $email]);
        // cleaning connection and database 
        $conn = null;
        $statment = null;
        $_SESSION['message'] = "Thank you, $name! Your information has been submitted successfully.";
        header("Location: /employee/E_list");
        exit();
    } catch (Exception $e) {
        $_SESSION["message"] = $e->getMessage();
    }

    // Redirect back to index.php
    header("Location: index.php");
    exit;
} else {
    $_SESSION["message"] = "wrong way to access";
    header("Location: index.php");
    exit;
}
