<?php


  $host = 'localhost';
  $db_name = 'Authentication_System';

  $dsn = 'mysql:hostname=' . $host . ';dbname=' . $db_name;

  $username = 'root';
  $pass = '';

  try {
    $con = new PDO($dsn, $username, $pass);
  } catch (PDOException $e) {
    echo $e->getMessage();
  }