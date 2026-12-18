<?php
include("config.php");

$url="https://anapioficeandfire.com/api/house/" . rand(1, 444);
 
$data=http_request_get($url);
  
$hasil=json_decode($data,true);
 
?>
<!DOCTYPE html>
<html>
  <head>
      <title>Book of Ice and Fire</title>
      <!-- CSS Bootstrap -->
      <link rel="stylesheet" href="bootstrap.min.css">
  </head>
  <body>
  
  <!-- navbar -->
  <nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-secondary">
    <a class="navbar-brand"><b>Book of Ice and Fire Info</b></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link text-light" href="index.html">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light" href="#">About</a>
        </li>
      </ul>
    </div>
  </nav>
  <!-- navbar -->

<div class="container" style="margin-top: 75px;">
    <div class="row">

  <!-- content -->
  <h1 class="text-center" style="margin-top: 75px;"><?php echo $hasil['name']; ?></h1>
  <div class="container" style="margin-top: 75px;">
    <div class="row">
      <ul class="list-group">
        <li class="list-group-item"><b>Nama : </b> <?php echo $hasil['name']; ?></li>
        <li class="list-group-item"><b>Wilayah : </b> <?php echo $hasil(", ", $hasil['region']); ?></li>
        <li class="list-group-item"><b>Lambang :</b> <?php echo $hasil['coatOfArms']; ?></li>
        <li class="list-group-item"><b>Kata-kata :</b> <?php echo $hasil['words']; ?></li>
        <li class="list-group-item"><b>Judul :</b> <?php echo $hasil['titles']; ?></li>
        <li class="list-group-item"><b>Kursi :</b> <?php echo $hasil['seats']; ?></li>
      </ul>
    </div>
  </div>
  <!-- content -->
  
  </body>
</html>