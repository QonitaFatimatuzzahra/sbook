<?php
session_start();

include "../koneksi.php";

if(!isset($_SESSION['status'])) {
  header("Location:../index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Titan+One&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Source+Serif+Pro:wght@200;700&family=Titan+One&display=swap" rel="stylesheet">

        <title>S-BOOKS</title> 
        <style>
        body {
            background-size: cover;
            font-family: 'Playfair Display', serif;
        }
        .card:hover {
          -webkit-transform: scale(1.08);
          transform: scale(1.08)
        }
        .nav-item:hover {
          -webkit-transform: scale(1.08);
          transform: scale(1.08)
        }
        .clear {
          clear:both;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background-color:rgb(255, 87, 0);">
  <div class="container">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarScroll">
      <ul class="navbar-nav my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" onclick="history.back(-1)" style="cursor:pointer;"><i class="bi bi-box-arrow-left "></i> Back</a>
        </li>     
      </ul>
    </div>
  </div>
</nav>