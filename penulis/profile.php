<?php
include "../koneksi.php";
include "header2.php";

$id_user = $_SESSION['id'];

$query = mysqli_query($conn, "SELECT * FROM user WHERE id_user='$id_user'");
$data = mysqli_fetch_array($query);
?>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-7 shadow p-2">
      <div class="row mt-3">
        <div class="col-md-12">
      <div class="float-end">
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions" class="text-secondary" style="text-decoration:none; cursor:pointer;"><i class="bi bi-gear"></i></a>

      <div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel" class="fw-bold">Setting <i class="bi bi-gear"></i></h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <p><a href="edit_profile.php" style="text-decoration:none;" class="text-dark">Edit profile</a></p>
          <hr>
          <p><a href="baca_nanti.php" style="text-decoration:none;" class="text-dark">Read later</a></p>
          <hr>
          <p><a href="liked_story.php" style="text-decoration:none;" class="text-dark">Liked story</a></p>
          <hr>
          <p><a href="logout.php" style="text-decoration:none;" class="text-dark">Logout <i class="bi bi-box-arrow-right"></i></a></p>
          <hr>
        </div>
      </div>
      </div>
        </div>
        <div class="col-md-5 text-center">
          <img src="../assets/img/user/<?php echo $data['foto'] ?>" alt="" style="width:100%;">
        </div>
        <div class="col-md-7 mt-3">
            <p class="fw-bold text-dark"><?php echo $data['name'] ?></p>
            <p class="">@<?php echo $data['username'] ?></p>

             <!-- untuk menghitung jumlah followers dan following -->
             <?php

              // untuk menghitung followers
              $hitung = mysqli_query($conn, "SELECT * FROM follow WHERE id_user='$_SESSION[id]'");
              $hasil = mysqli_num_rows($hitung);

              // untuk menghitung following
              $hitung_2 = mysqli_query($conn, "SELECT * FROM follow WHERE id_followers='$_SESSION[id]'");
              $hasil_4 = mysqli_num_rows($hitung_2);
              ?>

            <div class="row justify-content-center">
              <div class="col-md-auto">
              <a href="followers.php?id_user=<?=$_SESSION['id']?>" style="text-decoration:none;" class="text-dark"><small>Followers : <?=$hasil?></small></a>
              </div>
              <div class="col-md-auto">
              <a href="following.php?id_user=<?=$_SESSION['id']?>" style="text-decoration:none;" class="text-dark"><small>Following : <?=$hasil_4?></small></a>
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-md-12">
                <small><?php echo $data['bio'] ?></small>
              </div>
              <div class="col-md-12">
              <a href="<?php echo $data['tautan'] ?>"><small><?php echo $data['tautan'] ?></small></a>
              </div>
            </div>
        </div>
      </div>
      <hr>

      <!-- untuk menghitung berapa kali dilihat dan dilike -->
      <?php

      // untuk lihat
      $lihat = mysqli_query($conn, "SELECT * FROM reader WHERE id_penulis='$_SESSION[id]'");
      $hasil_1 = mysqli_num_rows($lihat);

      // untuk suka
      $suka = mysqli_query($conn, "SELECT * FROM suka WHERE id_penulis='$_SESSION[id]'");
      $hasil_2 = mysqli_num_rows($suka);
      ?>

      <details class="text-light">
      <summary class="text-center">
      <div class="d-grid gap-2">
        <h5 class="btn btn-sm btn-outline-secondary mb-2">My Story</h5>
      </div>
      </summary>
      <div class="row justify-content-center mb-4">
        <div class="col-md-auto">
          <small class="text-dark"><i class="bi bi-heart"></i> : <?=$hasil_2?></small>
        </div>
        <div class="col-md-auto">
          <small class="text-dark"><i class="bi bi-eye-fill"></i> : <?=$hasil_1?></small>
        </div>
      </div>
      <div class="row">
      <?php
      $story = mysqli_query($conn, "SELECT * FROM cerita WHERE status='published' AND id_penulis='$_SESSION[id]'");
      while($hasil = mysqli_fetch_array($story)) {
      ?>
      <div class="col-md-3 mb-2">
        <a href="cerita.php?id_cerita=<?=$hasil['id_cerita']?>" style="text-decoration:none; color:black;">
          <div class="card shadow-sm">
            <img src="../assets/img/cover/<?=$hasil['cover']?>" alt="cover" style="width:100%;">
            <div class="card-body m-0 p-0">
              <small class="m-1"><?php echo $hasil['judul_cerita']?></small> <br>
              <div class="row justify-content-end">

              <!-- untuk menghitung berapa kali dilihat -->
              <?php
              $lihat_2 = mysqli_query($conn, "SELECT * FROM reader WHERE id_cerita='$hasil[id_cerita]' AND id_penulis='$_SESSION[id]'");
              $hasil_3 = mysqli_num_rows($lihat_2);
              ?>

                <div class="col-md-5">
                  <small><i class="bi bi-eye-fill"></i> : <?=$hasil_3?></small>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>
      <?php } ?>
      </div>

        <br>

      </details>
</div> <!-- akhiran col -->
</div> <!-- akhiran row -->
</div> <!-- akhiran container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

      </body>
      </html>