<?php
session_start();

//initialising variables

$username = "";
$password = "";

$errors = array();

//connet to db

$db = mysqli_connect('localhost','root','','project') or die("could not connect to database");

//Register user

$username = mysqli_real_escape_string($db,$_POST['username']);
$email = mysqli_real_escape_string($db,$_POST['email']);
$pasword_1 = mysqli_real_escape_string($db,$_POST['password_1']);
$password_1- = mysqli_real_escape_string($db,$_POST['password_1']);

//form validation

if(empty($username)) {array_push($error, "Username is required")};
if(empty($email)) {array_push($error, "Email is required")};
if(empty($password_1)) {array_push($error, "Password_1 is required")};
if($password_1 !=password_2){array_push($errors, "Password do not match")};

// check db for existing user with username

$user_check_query = "SELECT * FROM user WHERE username = '$username' or '$email' LIMT 1";

$result = mysqli_query($db, $user_check_query);
$user = mysqli_fetch_assoc($result);

if($user) {
    if($user['username'] === $username)[array_push($errors, "Username alredy exist");]
    if($user['email'] === $username)[array_push($errors, "This email id already has a registered udsername");]
}

//Register the user if no error

if(count($errors) == 0){

    $password = mds($password_1); //this will encrypt the password
    $query = "INSERT INTO user (username, email, password) VALUES (;$username', '$email', '$password')";

    mysqli_query($db, $query);
    $_SESSION['username'] = $username;
    $_SESSION['success'] = "You are now logged in";

    header('location: index.php');
}
