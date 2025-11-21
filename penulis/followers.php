<?php
include "../koneksi.php";
include "header3.php";

if(isset($_GET['id_user'])) {
    $id_user = $_GET['id_user'];

    $query = mysqli_query($conn, "SELECT * FROM follow WHERE id_user='$id_user' ORDER BY id_follow DESC");
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 shadow p-3">
            <?php
            while($data = mysqli_fetch_array($query)) {

                // ambil data following dari tabel user
                $ambil = mysqli_query($conn, "SELECT * FROM user WHERE id_user='$data[id_followers]'");
                $tangkap = mysqli_fetch_array($ambil);
            ?>
            <a href="p_profile.php?id_user=<?=$tangkap['id_user']?>" style="text-decoration:none;" class="text-dark">
            <div class="row justify-content-center">
            <div class="col-md-6 border-top border-bottom p-1 mb-2">
                <div class="row">
                    <div class="col-md-4">
                        <img src="../assets/img/user/<?php echo $tangkap['foto'] ?>" alt="foto_profile" style="width:100%;">
                    </div>
                    <div class="col-md-8">
                        <p class="text-dark fw-bold pb-0 mb-0"><?php echo $tangkap['name'] ?></p>
                        <small class="text-secondary">@<?php echo $tangkap['username'] ?></small>
                    </div>
                </div>
            </div>
        </div>
            </a>
            <?php } ?>
        </div>
    </div>
</div>