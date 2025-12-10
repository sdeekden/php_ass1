<?php
$host = "localhost";
$username = "root";
$password = "";
$database_name = "test "

$conn = new mysqli($host,$username,$password,$database_name)

if(isset($_POST["username"])) {
    $username_from = $_POST["username"];
    $email_from = $_POST["email"];
    $password_from = $_POST["password"];
    
    $hased_password= pasword_hash($password_from,PASSWORD_BCRYPT)
    $insert_sq1 = "INSERT INTO users (username , email,password) VALUES ($username_form','$email_form','$hased_password')";
    $result = $conn->query($insert_sq1)
    if($RESULT ==TRUE){
        echo"inserting done";
    }

}