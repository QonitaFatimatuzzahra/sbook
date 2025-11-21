<?php
include "../koneksi.php";
include "header3.php";

$id_user = $_SESSION['id'];

// mencari tahu cerita apa saja yang disukai
$query = mysqli_query($conn, "SELECT * FROM baca_nanti WHERE id_user='$id_user'");
?>

<div class="container shadow p-3">
    <br>
    <div class="row">
        <?php
        while($data = mysqli_fetch_array($query)) {

            $ambil_cerita = mysqli_query($conn, "SELECT * FROM cerita WHERE status='published' AND id_cerita='$data[id_cerita]' AND id_penulis='$data[id_penulis]'");
            $da = mysqli_fetch_array($ambil_cerita);
        ?>
        <div class="col-md-2">
        <a href="cerita.php?id_cerita=<?=$da['id_cerita']?>" style="text-decoration:none;">
                        <div class="card shadow-sm">
                                <img src="../assets/img/cover/<?php echo $da['cover']?>" style="width:100%; height : 250px;" class="card-img-top" alt="...">
                                        <div class="card-footer bg-light">
                                                <div class="text-dark">
                                                        <small class="m-0 fw-bold"><?php echo $da['judul_cerita'] ?></small> <br>
                                                        <small><?=$da['penulis']?></small>

                                                        <?php
                                                        // untuk menghitung lihat
                                                       $lihat = mysqli_query($conn, "SELECT  * FROM reader WHERE id_cerita='$da[id_cerita]' AND id_penulis='$da[id_penulis]'");
                                                       $hitung_1 = mysqli_num_rows($lihat);

                                                       // untuk menghitung star
                                                       $star = mysqli_query($conn, "SELECT * FROM suka WHERE id_cerita='$da[id_cerita]' AND id_penulis='$da[id_penulis]'");
                                                       $hitung_2 = mysqli_num_rows($star);

                                                       // untuk menghitung komen
                                                       $komen = mysqli_query($conn, "SELECT * FROM komen WHERE id_cerita='$da[id_cerita]' AND id_penulis='$da[id_penulis]'");
                                                       $hitung_3 = mysqli_num_rows($komen);

                                                       // cek apakah sudah like atau belum
                                                       $suka = mysqli_query($conn, "SELECT * FROM suka WHERE id_cerita='$da[id_cerita]' AND id_penulis='$da[id_penulis]' AND id_user='$_SESSION[id]'");
                                                       $hasil = mysqli_num_rows($suka);
                                                        ?>

                                                        <div class="row text-center">
                                                                <div class="col-md-4">
                                                                        <small><i class="bi bi-eye-fill"></i> <?=$hitung_1?></small>
                                                                </div>
                                                                <div class="col-md-4">
                                                                        <?php
                                                                        if($hasil > 0) {
                                                                                ?>
                                                                                <small class="text-danger"><i class="bi bi-heart-fill"></i> <?=$hitung_2?></small>
                                                                                <?php
                                                                        } else {
                                                                                ?>
                                                                                <small><i class="bi bi-heart"></i> <?=$hitung_2?></small>
                                                                                <?php
                                                                        }
                                                                        ?>
                                                                </div>
                                                                <div class="col-md-4">
                                                                        <small><i class="bi bi-chat-right-text-fill"></i> <?=$hitung_3?></small>
                                                                </div>
                                                        </div>
                                                </div>
                                        </div>
                                </div>
                        </a>
                    </div>
                    <?php } ?>
    </div>
</div>


