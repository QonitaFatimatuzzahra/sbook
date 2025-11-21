<?php
include "../koneksi.php";

if(isset($_POST['like'])) {
    $id_cerita = $_POST['id_cerita'];
    $id_penulis = $_POST['id_penulis'];
    $id_user = $_POST['id_user'];
    $kategori = $_POST['kategori'];
    $author = $_POST['author'];

    // cek apakah sudah like atau belum
    $cek = mysqli_query($conn, "SELECT * FROM suka WHERE id_cerita='$id_cerita' AND id_penulis='$id_penulis' AND id_user='$id_user'");
    $hitung = mysqli_num_rows($cek);

    // jika belum
    if($hitung == 0) {

    $insert = mysqli_query($conn, "INSERT INTO suka (id_cerita, id_penulis, id_user, kategori, author) VALUES ('$id_cerita','$id_penulis','$id_user','$kategori','$author')");

    if($insert) {
        ?>
        <script>
            document.location="cerita.php?id_cerita=<?=$id_cerita?>";
        </script>
        <?php
    }

    // jika sudah
} else {
        ?>
        <script>
            document.location="cerita.php?id_cerita=<?=$id_cerita?>";
        </script>
        <?php
}
} else if(isset($_POST['unlike'])) {
    $id_cerita = $_POST['id_cerita'];
    $id_penulis = $_POST['id_penulis'];
    $id_user = $_POST['id_user'];

    $delete = mysqli_query($conn, "DELETE FROM suka WHERE id_cerita='$id_cerita' AND id_penulis='$id_penulis' AND id_user='$id_user'");

    if($delete) {
        ?>
        <script>
            document.location="cerita.php?id_cerita=<?=$id_cerita?>";
        </script>
        <?php
    }
}
?>