<?php

  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['Email'];
    $pass = sha1($_POST['Password']);
  } else {
    echo 'Access Denide!';
  }