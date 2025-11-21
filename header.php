<?php
session_start();

include 'koneksi.php';

if(isset($_SESSION['status'])){
  header('Location:penulis/index2.php');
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
        .judul-cerita {
          /* overflow: hidden;
          white-space: nowrap;
          text-overflow: ellipsis; */
        }
    </style>
</head>
<body>
        <nav class="navbar navbar-expand-lg navbar-dark shadow" style="background-color:rgb(255, 87, 0);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#" style="font-size: 25px;"><img src="assets/img/logo.jpg" style="height:37px; border-radius: 50%;" alt="" > S-BOOKS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarScroll">
      <ul class="navbar-nav ms-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
        <li class="nav-item pe-3">
          <a class="nav-link active" aria-current="page" href="index.php"><i class="bi bi-house-fill"></i> Home</a>
        </li>
        <li class="nav-item pe-4">
          <a class="nav-link" href="login.php"><i class="bi bi-journal-richtext"></i> Create story</a>
        </li>      
      </ul>
      <form class="d-flex" action="index.php" method="POST">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="keyword">
            <button class="btn btn-outline-light" type="submit" name="cari"><i class="bi bi-search"></i></button>
      </form>
    </div>
  </div>
</nav>
       


       