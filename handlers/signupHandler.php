<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
  include '../connection.php';

  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = sha1($_POST['password']);

    $error = [];

    // Email Validation
    $query = 'SELECT * FROM users WHERE Email = ?';
    $stm = $con->prepare($query);
    $stm->execute([$email]);
    if ($stm->fetch()) {
      $error[] = 'Invalid Email, This email is already exist.';
    }
    // Email Validation Check
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error[] = 'Please Write An Valid Email';
    }
    // Email Sanatize
    filter_var($email, FILTER_SANITIZE_EMAIL);


    $query1 = 'SELECT * FROM users WHERE Username = ?';
    $stm1 = $con->prepare($query1);
    $stm1->execute([$username]);
    if ($stm1->fetch()) {
      $error[] = 'Invalid Username, This username is already exist.';
    }

    if (!empty($error)) {
      foreach ($error as $err) {
        echo "<p style='color:red;'>$err</p>";
      }
    } else {
      $query2 = 'INSERT INTO users (Username, Email, Pass) VALUES (?, ?, ?)';
      $stm2 = $con->prepare($query2);
      $stm2->execute([$username, $email, $password]);

      if ($stm2->rowCount()) {
        echo "Insertion successful!";
      } else {
        echo "No rows were inserted.";
      }
    }



  } else {
    echo 'Access Denide';
  }