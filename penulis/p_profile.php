<?php
include "../koneksi.php";
include "header3.php";

if(isset($_GET['id_user'])) {

$id_user = $_GET['id_user'];

$query = mysqli_query($conn, "SELECT * FROM user WHERE id_user='$id_user'");
$data = mysqli_fetch_array($query);

}
?>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-7 shadow p-2">
      <div class="row mt-3">
        <div class="col-md-5 text-center">
          <img src="../assets/img/user/<?php echo $data['foto'] ?>" alt="" style="width:100%;">
        </div>
        <div class="col-md-7 mt-3">
            <p class="fw-bold text-dark"><?php echo $data['name'] ?></p>
            <p class="">@<?php echo $data['username'] ?></p>

            <!-- untuk menghitung jumlah followers dan following -->
            <?php

            // untuk menghitung followers
            $hitung = mysqli_query($conn, "SELECT * FROM follow WHERE id_user='$id_user'");
            $hasil = mysqli_num_rows($hitung);

            // untuk menghitung following
            $hitung_2 = mysqli_query($conn, "SELECT * FROM follow WHERE id_followers='$id_user'");
            $hasil_4 = mysqli_num_rows($hitung_2);
            ?>

            <div class="row justify-content-center">
              <div class="col-md-auto">
                <small>Followers : <?=$hasil?></small>
              </div>
              <div class="col-md-auto">
                <small>Following : <?=$hasil_4?></small>
              </div>
            </div>
            <div class="row mt-3 text-start">
              <div class="col-md-12">
                <small><?php echo $data['bio'] ?></small>
              </div>
              <div class="col-md-12">
              <a href="<?php echo $data['tautan'] ?>"><small><?php echo $data['tautan'] ?></small></a>
              </div>
            </div>
            <div class="row justify-content-center">
              <div class="col-md-8">

              <!-- cek apakah sudah follow atau belum -->
                <?php

                // cek apakah akun sendiri atau bukan
                if($id_user == $_SESSION['id']) {
                  echo "";
                } else {
                $cek = mysqli_query($conn, "SELECT * FROM follow WHERE id_user='$id_user' AND id_followers='$_SESSION[id]'");
                $result = mysqli_num_rows($cek);

                if($result == 0) {
                ?>
                <form action="t_follow.php" method="POST">
                <div class="d-grid gap-2">
                  <input type="hidden" name="id_user" value="<?php echo $id_user ?>">
                  <input type="submit" class="btn btn-outline-secondary btn-sm mt-3" name="follow" value="Follow">
                </div>
                </form>
                <?php } else { ?>
                <form action="t_follow.php" method="post">
                <div class="d-grid gap-2">
                  <input type="hidden" name="id_user" value="<?php echo $id_user ?>">
                  <input type="submit" class="btn btn-secondary btn-sm mt-3" name="unfollow" value="Unfollow">
                </div>
                </form>
                <?php } } ?>
              </div>
            </div>
        </div>
      </div>
      <hr>

      <!-- untuk menghitung berapa kali dilihat dan dilike -->
      <?php

      // untuk lihat
      $lihat = mysqli_query($conn, "SELECT * FROM reader WHERE id_penulis='$id_user'");
      $hasil_1 = mysqli_num_rows($lihat);

      // untuk suka
      $suka = mysqli_query($conn, "SELECT * FROM suka WHERE id_penulis='$id_user'");
      $hasil_2 = mysqli_num_rows($suka);
      ?>

      <details class="text-light">
      <summary class="text-center">
      <div class="d-grid gap-2">
        <h5 class="btn btn-sm btn-outline-secondary mb-2">Story</h5>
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
      $story = mysqli_query($conn, "SELECT * FROM cerita WHERE status='published' AND id_penulis='$id_user'");
      while($hasil = mysqli_fetch_array($story)) {
      ?>
      <div class="col-md-3">
        <a href="cerita.php?id_cerita=<?=$hasil['id_cerita']?>" style="text-decoration:none; color:black;">
          <div class="card shadow-sm">
            <img src="../assets/img/cover/<?=$hasil['cover']?>" alt="cover" style="width:100%;">
            <div class="card-body m-0 p-0">
              <small class="m-1"><?php echo $hasil['judul_cerita']?></small> <br>
              <div class="row justify-content-end">

              <!-- untuk menghitung berapa kali dilihat -->
              <?php
              $lihat_2 = mysqli_query($conn, "SELECT * FROM reader WHERE id_cerita='$hasil[id_cerita]' AND id_penulis='$id_user'");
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
      </details>
</div> <!-- akhiran col -->
</div> <!-- akhiran row -->
</div> <!-- akhiran container -->