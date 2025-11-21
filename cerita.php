        <?php
        include "koneksi.php";
        include "header2.php";

        if(isset($_GET['id_cerita'])) {
                $id = $_GET['id_cerita'];

                $query = mysqli_query($conn, "SELECT * FROM cerita WHERE status='published' AND id_cerita='$id'");
                $data = mysqli_fetch_array($query);
        }
        ?>
        
        <div class="container shadow-sm mt-5 mb-5 p-2">

                <div class="row">
                        <div class="col-md-8">
                               <h2 class="text-center mb-5 fw-bold"><?php echo $data['judul_cerita'] ?></h2>
                               <textarea name="cerita" id="" cols="30" rows="10" style="height:1200px;" disabled class="form-control"><?php echo $data['isi_cerita']?></textarea>
                        </div>
                        <div class="col-md-4">
                                <div class="box border rounded">
                                        <div class="row p-2">
                                                <div class="col-md-5">
                                                        <img src="assets/img/cover/<?=$data['cover']?>" alt="cover" style="width:100%;">
                                                </div>
                                                <div class="col-md-7">
                                                        <small>Title : <?php echo $data['judul_cerita'] ?></small> <br>
                                                        <small>Category : <?php echo $data['kategori_cerita'] ?></small> <br>
                                                        <small>Author : <?php echo $data['penulis'] ?></small> <br>
                                                        <small>Released : <?php echo $data['tanggal_publish'] ?></small>

                                                        <?php
                                                        // untuk menghitung lihat
                                                        $lihat = mysqli_query($conn, "SELECT  * FROM reader WHERE id_cerita='$id' AND id_penulis='$data[id_penulis]'");
                                                        $hitung_1 = mysqli_num_rows($lihat);

                                                        // untuk menghitung star
                                                        $star = mysqli_query($conn, "SELECT * FROM suka WHERE id_cerita='$id' AND id_penulis='$data[id_penulis]'");
                                                        $hitung_2 = mysqli_num_rows($star);

                                                        // untuk menghitung komen
                                                        $komen = mysqli_query($conn, "SELECT * FROM komen WHERE id_cerita='$id' AND id_penulis='$data[id_penulis]'");
                                                        $hitung_3 = mysqli_num_rows($komen);
                                                        ?>

                                                        <div class="row mt-4 text-center">
                                                                <div class="col-md-4">
                                                                        <small class="btn btn-sm btn-outline-light" style="color:black;"><i class="bi bi-eye-fill"></i> <?=$hitung_1?></small>
                                                                </div>
                                                                <div class="col-md-4">
                                                                                <small class="btn btn-outline-light btn-sm" style="color:black;" name="like"><i class="bi bi-heart"></i> <?=$hitung_2?></small>
                                                                </div>
                                                                <div class="col-md-4">
                                                                        <a href="#komen"><small class="btn btn-sm btn-outline-light" style="color:black;"><i class="bi bi-chat-right-text"></i> <?=$hitung_3?></small></a>
                                                                </div>
                                                        </div>
                                                </div>
                                                <div class="col-md-12">
                                                        <hr>
                                                        <p class="fw-bold ms-3" id="komen">Comment</p>
                                                        <?php
                                                        $cek_komen = mysqli_query($conn, "SELECT * FROM komen WHERE id_cerita='$id' AND id_penulis='$data[id_penulis]' ORDER BY id_komen DESC");
                                                        
                                                        // cek apakah ada komen atau tidak
                                                        $jumlah = mysqli_num_rows($cek_komen);

                                                        // jika tidak
                                                        if($jumlah == 0) {
                                                                ?> <small class="text-secondary ms-3">no comments yet</small> <?php
                                                        // jika ada
                                                        } else {
                                                        while($dat = mysqli_fetch_array($cek_komen)) {
                                                                
                                                                // mengambil foto user
                                                                $ambil_foto = mysqli_query($conn, "SELECT * FROM user WHERE id_user = $dat[id_user]");
                                                                $tangkap = mysqli_fetch_array($ambil_foto);

                                                                $foto = $tangkap['foto'];
                                                        ?>
                                                        <div class="box mb-2 border p-1">
                                                                <div class="row">
                                                                        <div class="col-md-4 text-center">
                                                                                <img src="assets/img/user/<?php echo $foto ?>" alt="" style="width:100%;">
                                                                        </div>
                                                                        <div class="col-md-8 ps-0 ms-0">
                                                                                <?php
                                                                                if($tangkap['id_user'] == $data['id_penulis']) {
                                                                                        ?> <small class="fw-bold text-success"><?php echo $tangkap['username'] ?></small> <?php
                                                                                } else {
                                                                                        ?> <small class="fw-bold text-danger"><?php echo $tangkap['username'] ?></small> <?php
                                                                                }
                                                                                ?>
                                                                                <small><?php echo $dat['komen'] ?></small>
                                                                        </div>
                                                                </div> <!-- akhiran row ke-3 -->
                                                        </div>
                                                        <?php } } ?>
                                                </div>
                                        </div> <!-- akhiran row ke-2 -->
                                </div>
                        </div>
                </div> <!-- akhiran row ke-1 -->

        </div>
    
    
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

  </body>
</html>