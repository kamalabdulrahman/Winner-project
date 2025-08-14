<?php

$username = $_POST["username"];
$email = $_POST["email"];
$password = $_POST["password"];


$errors = [
   "usernameerror" => "",
   "emailerror" => "",
   "passworderror" => "",
];


if (isset($_POST["submit"])) {






   $username = mysqli_real_escape_string($conn, $_POST["username"]);
   $email =    mysqli_real_escape_string($conn, $_POST["email"]);
   $password = mysqli_real_escape_string($conn, $_POST["password"]);


   $sql = "INSERT INTO users( username, email, password)
    VALUES('$username' , '$email' , '$password') ";


   if (empty($username)) {
      $errors["usernameerror"] =  "Please enter your username";
   } elseif (empty($email)) {
      $errors["emailerror"] =  "Please enter your email";
   } elseif (empty($password)) {
      $errors["passworderror"] =  "Please enter your password";
   }
   /*elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
   echo "please, Enter the correct email";
}*/ else {
      if (mysqli_query($conn, $sql)) {
         header("location: index.php");
      } else {
         echo "Error";
      }
   }
}

   





   //echo $username . $email . $password; 
   
   // mysqli_query($conn , $sql);
