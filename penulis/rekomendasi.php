<!-- awalan up to date -->


<div class="row">
        
<?php
include "../koneksi.php";

// lihat apa yang disukai oleh user
$lihat_suka = mysqli_query($conn, "SELECT * FROM suka WHERE id_user='$_SESSION[id]'");
$hitung = mysqli_num_rows($lihat_suka);

if($hitung == 0) {
    echo "";
} else {

    ?> <h4 class="fw-bold ms-5 mb-4 mt-4">Recommendation</h4> <?php

while($user_suka = mysqli_fetch_array($lihat_suka)) {
 
$query = mysqli_query($conn, "SELECT * FROM cerita WHERE status='published' AND penulis LIKE '%$user_suka[author]%' OR kategori_cerita LIKE '%$user_suka[kategori]%' ORDER BY id_cerita DESC LIMIT 12");

$data =mysqli_fetch_array($query);
?>
        <div class="cover col-md-2 mb-4">
                <a href="cerita.php?id_cerita=<?php echo $data['id_cerita']?>" style="text-decoration:none;">
                        <div class="card shadow-sm">
                                        <img src="../assets/img/cover/<?php echo $data['cover']?>" style="width:100%; height:250px;" class="card-img-top" alt="...">
                                <div class="card-footer">
                                        <div class="text-dark">
                                        <small class="m-0 fw-bold"><?php echo $data['judul_cerita'] ?></small> <br>

                                        <?php
                                               // untuk menghitung lihat
                                               $lihat = mysqli_query($conn, "SELECT  * FROM reader WHERE id_cerita='$data[id_cerita]' AND id_penulis='$data[id_penulis]'");
                                               $hitung_1 = mysqli_num_rows($lihat);

                                               // untuk menghitung star
                                               $star = mysqli_query($conn, "SELECT * FROM suka WHERE id_cerita='$data[id_cerita]' AND id_penulis='$data[id_penulis]'");
                                               $hitung_2 = mysqli_num_rows($star);

                                               // untuk menghitung komen
                                               $komen = mysqli_query($conn, "SELECT * FROM komen WHERE id_cerita='$data[id_cerita]' AND id_penulis='$data[id_penulis]'");
                                               $hitung_3 = mysqli_num_rows($komen);

                                                // cek apakah sudah like atau belum
                                                $suka = mysqli_query($conn, "SELECT * FROM suka WHERE id_cerita='$data[id_cerita]' AND id_penulis='$data[id_penulis]' AND id_user='$_SESSION[id]'");
                                                $hasil = mysqli_num_rows($suka); 
                                                ?>

                                                <small><?=$data['penulis']?></small>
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
                                                                <small><i class="bi bi-chat-right-text"></i> <?=$hitung_3?></small>
                                                        </div>
                                                </div>
                                        </div>
                                </div>
                        </div>
                </a>              
        </div>
        <?php } } ?>         
</div> <!-- akhiran row pertama -->
<!-- akhiran up to date -->