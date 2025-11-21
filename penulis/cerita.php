        <?php
        include "../koneksi.php";
        include "header3.php";

        if(isset($_GET['id_cerita'])) {
                $id = $_GET['id_cerita'];

                $query = mysqli_query($conn, "SELECT * FROM cerita WHERE id_cerita='$id'");
                $data = mysqli_fetch_array($query);

                // masukan jumlah lihat
                $id_penulis = $data['id_penulis'];
                $id_user = $_SESSION['id'];

                // cek apakah user pernah melihat ini atau belum
                $cek = mysqli_query($conn, "SELECT * FROM reader WHERE id_cerita='$id' AND id_user='$id_user'");
                $hitung = mysqli_num_rows($cek);

                // jika belum
                if($hitung == 0) {
                        $masukan_jumlah_lihat = mysqli_query($conn, "INSERT INTO reader (id_cerita, id_penulis, id_user) VALUES ('$id','$id_penulis','$id_user')");

                        if($masukan_jumlah_lihat) {
                                $ambil = mysqli_query($conn, "SELECT * FROM reader WHERE id_cerita='$id' AND id_penulis='$data[id_penulis]'");
                                $suka = mysqli_num_rows($ambil);

                                $update = mysqli_query($conn, "UPDATE cerita SET star='$suka' WHERE id_cerita='$id' AND id_penulis='$data[id_penulis]'");
                        }
                // jika sudah
                } else {
                        echo "";
                }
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
                                                        <img src="../assets/img/cover/<?=$data['cover']?>" alt="cover" style="width:100%;">
                                                </div>
                                                <div class="col-md-7">
                                                        <a href="p_profile.php?id_user=<?=$data['id_penulis']?>" class="text-dark" style="text-decoration:none;">
                                                        <small>Title : <?php echo $data['judul_cerita'] ?></small> <br>
                                                        <small>Category : <?php echo $data['kategori_cerita'] ?></small> <br>
                                                        <small>Author : <?php echo $data['penulis'] ?></small> <br>
                                                        <small>Released : <?php echo $data['tanggal_publish'] ?></small>
                                                        </a>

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

                                                        <div class="row mt-4">
                                                                <div class="col-md-4">
                                                                        <small class="btn btn-sm btn-outline-light" style="color:black;"><i class="bi bi-eye-fill"></i> <?=$hitung_1?></small>
                                                                </div>
                                                                <div class="col-md-4">
                                                                        <?php
                                                                        $cekk = mysqli_query($conn, "SELECT * FROM suka WHERE id_cerita='$id' AND id_penulis='$data[id_penulis]' AND id_user='$_SESSION[id]'");
                                                                        $cekkk = mysqli_num_rows($cekk);

                                                                        if($cekkk == 0) {
                                                                        ?>
                                                                        <form action="t_like.php" method="post">
                                                                                <input type="hidden" name="id_cerita" value="<?=$id?>">
                                                                                <input type="hidden" name="id_penulis" value="<?=$data['id_penulis']?>">
                                                                                <input type="hidden" name="id_user" value="<?=$_SESSION['id']?>">
                                                                                <input type="hidden" name="kategori" value="<?=$data['kategori_cerita']?>">
                                                                                <input type="hidden" name="author" value="<?=$data['penulis']?>">
                                                                                <button class="btn btn-outline-light btn-sm" style="color:black;" name="like"><i class="bi bi-heart"></i> <?=$hitung_2?></button>
                                                                        </form>
                                                                        <?php } else { ?>
                                                                                <form action="t_like.php" method="post">
                                                                                <input type="hidden" name="id_cerita" value="<?=$id?>">
                                                                                <input type="hidden" name="id_penulis" value="<?=$data['id_penulis']?>">
                                                                                <input type="hidden" name="id_user" value="<?=$_SESSION['id']?>">
                                                                                <button class="btn btn-outline-light btn-sm text-danger" style="color:black;" name="unlike"><i class="bi bi-heart-fill"></i> <?=$hitung_2?></button>
                                                                        </form> <?php } ?>
                                                                </div>
                                                                <div class="col-md-4">
                                                                        <a href="#komen"><small class="btn btn-sm btn-outline-light" style="color:black;"><i class="bi bi-chat-right-text"></i> <?=$hitung_3?></small></a>
                                                                </div>
                                                                <div class="col-md-12">
                                                                        <?php
                                                                        if($data['id_penulis'] == $_SESSION['id']) {
                                                                                ?>
                                                                                <form action="t_komen.php" method="post">
                                                                                        <input type="hidden" name="id_cerita" value="<?php echo $id?>">
                                                                                        <div class="d-grid gap-2">
                                                                                        <input type="submit" class="btn btn-sm btn-outline-warning mt-2" name="unpublish" value="unpublish">
                                                                                        </div>
                                                                                </form>
                                                                                <?php
                                                                        } else {
                                                                                ?>
                                                                                <div class="row justify-content-center mt-2">
                                                                                        <?php
                                                                                        // cek apakah tombol sudah dipencet atau belum
                                                                                        $baca_nanti = mysqli_query($conn, "SELECT * FROM baca_nanti WHERE id_cerita='$id' AND id_penulis='$id_penulis' AND id_user='$id_user'");
                                                                                        $hasil = mysqli_num_rows($baca_nanti);

                                                                                        if($hasil == 0) {
                                                                                        ?>
                                                                                        <div class="col-md-12 pb-0 text-end">
                                                                                                <form action="t_komen.php" method="POST">
                                                                                                        <input type="hidden" name="id_cerita" value="<?php echo $id ?>">
                                                                                                        <input type="hidden" name="id_penulis" value="<?php echo $id_penulis ?>">
                                                                                                        <div class="d-grid gap-2">
                                                                                                        <input type="submit" name="baca_nanti" class="btn btn-sm btn-outline-success mt-1 ms-2" value="Read later">
                                                                                                        </div>
                                                                                                </form>
                                                                                        </div>
                                                                                        <?php } else { ?>
                                                                                                <div class="col-md-12 pb-0 text-end">
                                                                                                <form action="t_komen.php" method="POST">
                                                                                                        <input type="hidden" name="id_cerita" value="<?php echo $id ?>">
                                                                                                        <input type="hidden" name="id_penulis" value="<?php echo $id_penulis ?>">
                                                                                                        <div class="d-grid gap-2">
                                                                                                        <input type="submit" name="unbaca_nanti" class="btn btn-sm btn-outline-danger mt-1 ms-2" value="Done">
                                                                                                        </div>
                                                                                                </form>
                                                                                                </div>
                                                                                                <?php } ?>
                                                                                        <div class="col-md-12 mt-1 mb-0 text-end">
                                                                                <details class="text-light">
                                                                                        <summary>
                                                                                                <small class="btn btn-sm btn-outline-danger mb-1"><i class="bi bi-exclamation-triangle"></i> Report</small>
                                                                                        </summary>
                                                                                        <div class="result">
                                                                                                <form action="t_komen.php" method="post">
                                                                                                        <input type="hidden" name="id_cerita" value="<?php echo $id ?>">
                                                                                                        <input type="hidden" name="id_penulis" value="<?php echo $id_penulis ?>">
                                                                                                        <div class="row">
                                                                                                                <div class="col-md-12">
                                                                                                                        <input type="text" name="ket" class="form-control form-control-sm" placeholder="">
                                                                                                                </div>
                                                                                                                <div class="col-md-12 mt-1">
                                                                                                                <div class="d-grid gap-2">
                                                                                                                        <button type="submit" name="report" class="btn btn-sm btn-danger">Report <i class="bi bi-send-fill"></i></button>
                                                                                                                </div>
                                                                                                                </div>
                                                                                                        </div>
                                                                                                </form>
                                                                                        </div>
                                                                                </details>
                                                                                </div>
                                                                                </div>
                                                                                <?php
                                                                        }
                                                                        ?>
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
                                                        <a href="p_profile.php?id_user=<?=$dat['id_user']?>" style="text-decoration:none;" class="text-dark">
                                                        <div class="box mb-2 border p-1">
                                                                <div class="row">
                                                                        <div class="col-md-4 text-center">
                                                                                <img src="../assets/img/user/<?php echo $foto ?>" alt="" style="width:100%;">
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
                                                        </a>
                                                        <?php } } ?>
                                                        <form action="t_komen.php" method="post" class="mt-3">
                                                                <div class="row justify-content-center">
                                                                        <div class="col-md-10">
                                                                                <input type="hidden" name="id_cerita" value="<?=$id?>">
                                                                                <input type="hidden" name="id_penulis" value="<?=$data['id_penulis']?>">
                                                                                <input type="hidden" name="id_user" value="<?=$_SESSION['id']?>">
                                                                                <input type="text" class="form-control form-control-sm" name="komen">
                                                                        </div>
                                                                        <div class="col-md-2">
                                                                                <button class="btn btn-sm btn-outline-success" name="submit"><i class="bi bi-send-fill"></i></button>
                                                                        </div>
                                                                </div>
                                                        </form>
                                                </div>
                                        </div> <!-- akhiran row ke-2 -->
                                </div>
                        </div>
                </div> <!-- akhiran row ke-1 -->

        </div>
    
    
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

  </body>
</html>