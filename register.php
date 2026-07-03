<?php
session_start();
error_reporting(E_ALL);

$db = mysqli_connect('localhost','root','','project 1');

if (isset($_POST['register'])) {

    $userid= mysqli_real_escape_string($db, $_POST['uid']);
    $name= mysqli_real_escape_string($db, $_POST['name']);
    $email= mysqli_real_escape_string($db, $_POST['email']);
    $phone= mysqli_real_escape_string($db, $_POST['Phone']);
    $college= mysqli_real_escape_string($db, $_POST['college']);
    $course= mysqli_real_escape_string($db,$_POST['course']);
    $password= mysqli_real_escape_string($db,$_POST['password']);

    // Check existing user
    $check = "SELECT * FROM interns WHERE user_id='$userid' OR email='$email' LIMIT 1";
    $result = mysqli_query($db, $check);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        if ($user['user_id'] === $userid) {
            echo "<script>alert('User ID already exists');</script>";
            include("intern-reg.html");
            exit;
        }

        if ($user['email'] === $email) {
            echo "<script>alert('Email already exists');</script>";
            include("intern-reg.html");
            exit;
        }
    }

    // Hash password
    $password=md5($password);

    // Insert data
    $query = "INSERT INTO interns (user_id, name, email, phone, college, course, password)
              VALUES ('$userid', '$name', '$email', '$phone', '$college', '$course', '$password')";

    mysqli_query($db, $query);

    echo "<script>alert('Registration Successful');</script>";
    include("intern.html");
}
?>