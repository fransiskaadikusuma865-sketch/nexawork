<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/User.php";

session_start();

$db = new Database();
$conn = $db->connect();

$userModel = new User($conn);

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = $userModel->login($email,$password);

    if($user){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];

        header("Location: ../pages/booking.php");

    }else{

        echo "Login gagal";

    }

}