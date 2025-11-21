<?php
include "../koneksi.php";
include "header2.php";
?>

<div class="container p-3">
    <form action="" method="POST" class="mb-5">
        <div class="row">
            <div class="col-md-11">
                <input type="text" name="keyword" class="form-control" placeholder="Find something" autofocus>
            </div>
            <div class="col-md-1">
                <button class="btn btn-secondary" name="search"><i class="bi bi-search"></i></button>
            </div>
        </div>
    </form>

    <div class="row p-2">
    <?php
    if(isset($_POST['search'])) {
        $keyword = $_POST['keyword'];

        $query_1 = mysqli_query($conn, "SELECT * FROM user WHERE username LIKE '%$keyword%' OR email LIKE '%$keyword%' OR name LIKE '%$keyword%' ORDER BY id_user DESC");
        $query_2 = mysqli_query($conn, "SELECT * FROM cerita WHERE status='published' AND judul_cerita LIKE '%$keyword%' OR penulis LIKE '%$keyword%' OR kategori_cerita LIKE '%$keyword%' ORDER BY id_cerita DESC");

        ?> <p class="text-center text-secondary mt-2 mb-4">Account</p> <?php
        while($data_1 = mysqli_fetch_array($query_1)) {
            ?>
            <a href="p_profile.php?id_user=<?=$data_1['id_user']?>" style="text-decoration:none;" class="text-dark">
            <div class="col-md-4 border p-1">
                <div class="row">
                    <div class="col-md-4">
                        <img src="../assets/img/user/<?php echo $data_1['foto'] ?>" alt="foto_profile" style="width:100%;">
                    </div>
                    <div class="col-md-8">
                        <p class="text-dark fw-bold pb-0 mb-0"><?php echo $data_1['name'] ?></p>
                        <small class="text-secondary">@<?php echo $data_1['username'] ?></small>
                    </div>
                </div>
            </div>
            </a>
            <?php }
        ?> <p class="text-center text-secondary mt-4 mb-4">Stories</p> <?php
        while($data_2 = mysqli_fetch_array($query_2)) {
            ?>
            <div class="cover col-md-2 mb-4">
                        <a href="cerita.php?id_cerita=<?php echo $data_2['id_cerita']?>" style="text-decoration:none;">
                                <div class="card shadow-sm">
                                                <img src="../assets/img/cover/<?php echo $data_2['cover']?>" style="width:100%;" class="card-img-top" alt="...">
                                        <div class="card-footer">
                                                <div class="text-dark">
                                                <small class="m-0 fw-bold"><?php echo $data_2['judul_cerita'] ?></small> <br>

                                                <?php
                                                       // untuk menghitung lihat
                                                       $lihat = mysqli_query($conn, "SELECT  * FROM reader WHERE id_cerita='$data_2[id_cerita]' AND id_penulis='$data_2[id_penulis]'");
                                                       $hitung_1 = mysqli_num_rows($lihat);

                                                       // untuk menghitung star
                                                       $star = mysqli_query($conn, "SELECT * FROM suka WHERE id_cerita='$data_2[id_cerita]' AND id_penulis='$data_2[id_penulis]'");
                                                       $hitung_2 = mysqli_num_rows($star);

                                                       // untuk menghitung komen
                                                       $komen = mysqli_query($conn, "SELECT * FROM komen WHERE id_cerita='$data_2[id_cerita]' AND id_penulis='$data_2[id_penulis]'");
                                                       $hitung_3 = mysqli_num_rows($komen);
                                                        ?>

                                                        <small><?=$data_2['penulis']?></small>
                                                        <div class="row">
                                                                <div class="col-md-4">
                                                                        <small><i class="bi bi-eye-fill"></i> <?=$hitung_1?></small>
                                                                </div>
                                                                <div class="col-md-4">
                                                                        <small><i class="bi bi-hand-thumbs-up"></i> <?=$hitung_2?></small>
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
            <?php }
    }
    ?>
    </div>

</div>