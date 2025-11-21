<?php
session_start();
include "../koneksi.php";

if(isset($_POST['follow'])) {
    $id_user = $_POST['id_user'];
    $id_followers = $_SESSION['id'];

    $insert = mysqli_query($conn, "INSERT INTO follow (id_user, id_followers) VALUES ('$id_user','$id_followers')");

    if($insert) {
        ?>
        <script>
            document.location="p_profile.php?id_user=<?=$id_user?>";
        </script>
        <?php
    } else {
        echo "gagal";
    }

} else if(isset($_POST['unfollow'])) {
    $id_user = $_POST['id_user'];
    $id_followers = $_SESSION['id'];

    $delete = mysqli_query($conn, "DELETE FROM follow WHERE id_user='$id_user' AND id_followers='$id_followers'");

    if($delete) {
        ?>
        <script>
            document.location="p_profile.php?id_user=<?=$id_user?>";
        </script>
        <?php
    } else {
        echo "gagal";
    }
}
?>