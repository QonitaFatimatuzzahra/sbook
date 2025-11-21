<?php
include "header.php";
?>

 <!-- untuk cerita -->

 <div class="container p-3 border shadow">

        <h4 class="fw-bold ms-5 mb-4 mt-4">Up to date</h4>

        <div class="row">
                
        <?php
        include "koneksi.php";
        $query = mysqli_query($conn, "SELECT * FROM cerita WHERE status='published' ORDER BY id_cerita DESC LIMIT 12");
        $no=0;
        if(isset($_POST['cari'])) {
                $kw = $_POST['keyword'];

                $query = mysqli_query($conn, "SELECT * FROM cerita WHERE judul_cerita LIKE '%$kw%' OR kategori_cerita LIKE '%$kw%' ORDER BY id_cerita DESC");
                $hitung = mysqli_num_rows($query);

                if($hitung == 0) {
                        ?> <div class="text-secondary text-center">what you are looking for does not exist</div> <?php
                }
        }
        while($data =mysqli_fetch_array($query)){
        $no++
        ?>
                <div class="cover col-md-2 mb-4">
                        <a href="cerita.php?id_cerita=<?php echo $data['id_cerita']?>" style="text-decoration:none;">
                                <div class="card shadow-sm">
                                                <img src="assets/img/cover/<?php echo $data['cover']?>" style="width:100%; height:250px;" class="card-img-top" alt="...">
                                        <div class="card-footer">
                                                <div class="text-dark">
                                                <small class="judul-cerita m-0 fw-bold"><?php echo $data['judul_cerita'] ?></small> <br>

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
                                                        ?>

                                                        <small><?php echo $data['penulis'] ?></small>
                                                        <div class="row text-center">
                                                                <div class="col-md-4">
                                                                        <small><i class="bi bi-eye-fill"></i> <?=$hitung_1?></small>
                                                                </div>
                                                                <div class="col-md-4">
                                                                        <small><i class="bi bi-heart"></i> <?=$hitung_2?></small>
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
                <?php } ?>         
        </div> <!-- akhiran row pertama -->

        <hr>
        <h4 class="fw-bold ms-5 mb-4 text-dark">Favorite</h4>

        <div class="row">
                
        <?php
        include "koneksi.php";
        $query = mysqli_query($conn, "SELECT * FROM cerita WHERE status='published' ORDER BY star DESC LIMIT 6");
        $no=0;
        if(isset($_POST['cari'])) {
                $kw = $_POST['keyword'];
        }
        while($data =mysqli_fetch_array($query)){
        $no++
        ?>
                <div class="cover col-md-2 mb-4">
                        <a href="cerita.php?id_cerita=<?php echo $data['id_cerita']?>" style="text-decoration:none;">
                                <div class="card shadow-sm">
                                                <img src="assets/img/cover/<?php echo $data['cover']?>" style="width:100%;" class="card-img-top" alt="...">
                                        <div class="card-footer">
                                                <div class="text-dark">
                                                <small class="judul-cerita m-0 fw-bold"><?php echo $data['judul_cerita'] ?></small> <br>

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
                                                        ?>

                                                        <small><?=$data['penulis']?></small>
                                                        <div class="row text-center">
                                                                <div class="col-md-4">
                                                                        <small><i class="bi bi-eye-fill"></i> <?=$hitung_1?></small>
                                                                </div>
                                                                <div class="col-md-4">
                                                                        <small><i class="bi bi-heart"></i> <?=$hitung_2?></small>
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
                <?php } ?>         
        </div> <!-- akhiran row kedua -->
        <hr>

        <h4 class="fw-bold ms-5 mb-4 text-dark">Another stoies</h4>
        <div class="row">
                
        <?php
        include "koneksi.php";
        $query = mysqli_query($conn, "SELECT * FROM cerita WHERE status='published'");
        $no=0;
        if(isset($_POST['cari'])) {
                $kw = $_POST['keyword'];
        }
        while($data =mysqli_fetch_array($query)){
        $no++
        ?>
                <div class="cover col-md-2 mb-4">
                        <a href="cerita.php?id_cerita=<?php echo $data['id_cerita']?>" style="text-decoration:none;">
                                <div class="card shadow-sm">
                                                <img src="assets/img/cover/<?php echo $data['cover']?>" style="width:100%;" class="card-img-top" alt="...">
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
                                                        ?>

                                                        <small><?=$data['penulis']?></small>
                                                        <div class="row text-center">
                                                                <div class="col-md-4">
                                                                        <small><i class="bi bi-eye-fill"></i> <?=$hitung_1?></small>
                                                                </div>
                                                                <div class="col-md-4">
                                                                        <small><i class="bi bi-heart"></i> <?=$hitung_2?></small>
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
                <?php } ?>         
        </div> <!-- akhiran row ketiga -->
 </div> <!-- akhiran container ketiga -->
        
</body>
</html>