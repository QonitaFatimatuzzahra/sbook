<?php
include "../koneksi.php";
include "header2.php";

$id_penulis = $_SESSION['id'];
$query = mysqli_query($conn, "SELECT * FROM cerita WHERE status='unpublished' AND id_penulis='$id_penulis'");

$cek_1 = mysqli_num_rows($query);
$no = 0;
?>


<div class="container shadow">

        <a href="form_add_story.php?id_penulis=<?=$id_penulis?>" class="btn btn-outline-success float-end mb-5 mt-5">Make my own Story</a>
        <div class="clear"></div>

        <?php
        if(isset($_GET['alert_h'])) {
                if($_GET['alert_h'] == "berhasil") {
                ?> <div class="bg-success p-2 text-center text-light mb-3">Story deleted successfully!</div> <?php
        } else if($_GET['alert_h'] == "gagal") {
                ?> <div class="bg-danger p-2 text-center text-light mb-3">Story failed to delete!</div> <?php
        }
        }
        ?>

        <h3 class="text-start fw-bold mb-5">Unpublished story</h3>

        <?php
        if(isset($_GET['alert_u'])) {
                if($_GET['alert_u'] == "berhasil") {
                ?> <div class="bg-success p-2 text-center text-light mb-3">Story unpublished successfully!</div> <?php
        } else if($_GET['alert_u'] == "gagal") {
                ?> <div class="bg-danger p-2 text-center text-light mb-3">Story failed to unpublish!</div> <?php
        }
        }
        ?>

        <div class="row">
                <?php
                if($cek_1 == 0) {
                        ?> <div class="text-center mt-5 text-secondary">there is no story that has not been published</div> <?php
                } else {
                
                while($data = mysqli_fetch_array($query)) {
                ?>
                <div class="col-md-2">
                        <a href="form_edit_story.php?id_cerita=<?=$data['id_cerita']?>&id_penulis=<?=$id_penulis?>" style="text-decoration:none;">
                                <div class="card shadow-sm">
                                                <img src="../assets/img/cover/<?php echo $data['cover']?>" style="width:100%;" class="card-img-top" alt="...">
                                        <div class="card-footer bg-light">
                                                <div class="text-dark">
                                                        <small class="m-0 fw-bold"><?php echo $data['judul_cerita'] ?></small> <br>
                                                        <small><?=$data['penulis']?></small>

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
                <?php } }?>
        </div>

        <h3 class="fw-bold mb-5 mt-5">Published story</h3>

        <?php
        if(isset($_GET['alert'])) {
                if($_GET['alert'] == "berhasil") {
                ?> <div class="bg-success p-2 text-center text-light mb-3">Story published successfully!</div> <?php
        } else if($_GET['alert'] == "gagal") {
                ?> <div class="bg-danger p-2 text-center text-light mb-3">Story failed to publish!</div> <?php
        }
        }
        ?>

        <div class="row">
                <?php
                include "../koneksi.php";

                $query = mysqli_query($conn, "SELECT * FROM cerita WHERE status='published' AND id_penulis='$_SESSION[id]' ORDER BY id_cerita DESC");
                $cek_2 = mysqli_num_rows($query);

                if($cek_2 == 0) {
                        ?> <div class="text-center mt-5 text-secondary mb-4">No stories have been published yet</div> <?php
                } else {
                while($da = mysqli_fetch_array($query)) {
                ?>
                <div class="col-md-2">
                <a href="cerita.php?id_cerita=<?=$da['id_cerita']?>" style="text-decoration:none;">
                        <div class="card shadow-sm">
                                <img src="../assets/img/cover/<?php echo $da['cover']?>" style="width:100%;" class="card-img-top" alt="...">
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
                <?php } }?>
        </div> <!-- akhiran row -->
</div> <!-- akhiran container -->