<?php
session_start();
include "../koneksi.php";

if(isset($_POST['submit'])) {
    $id_cerita = $_POST['id_cerita'];
    $id_penulis = $_POST['id_penulis'];
    $id_user = $_POST['id_user'];
    $komen = htmlspecialchars($_POST['komen']);

    $insert = mysqli_query($conn, "INSERT INTO komen (id_cerita, id_penulis, id_user, komen) VALUES ('$id_cerita','$id_penulis','$id_user','$komen')");

    if($insert) {
        ?>
        <script>
            document.location="cerita.php?id_cerita=<?=$id_cerita?>";
        </script>
        <?php
    }
} else if(isset($_POST['report'])) {
    $id_cerita = $_POST['id_cerita'];
    $id_penulis = $_POST['id_penulis'];
    $id_user = $_SESSION['id'];
    $report = $_POST['ket'];

    $insert = mysqli_query($conn, "INSERT INTO report(id_cerita, id_penulis, id_user, report) VALUES ('$id_cerita','$id_penulis','$id_user','$report')");

    if($insert) {
        ?>
        <script>
            document.location="cerita.php?id_cerita=<?=$id_cerita?>";
        </script>
        <?php
    }
} else if(isset($_POST['baca_nanti'])) {
    $id_cerita = $_POST['id_cerita'];
    $id_penulis = $_POST['id_penulis'];
    $id_user = $_SESSION['id'];

    $insert = mysqli_query($conn, "INSERT INTO baca_nanti(id_cerita, id_penulis, id_user) VALUES ('$id_cerita','$id_penulis','$id_user')");

    if($insert) {
        ?>
        <script>
            document.location="cerita.php?id_cerita=<?=$id_cerita?>";
        </script>
        <?php
    }
} else if(isset($_POST['unbaca_nanti'])) {
    $id_cerita = $_POST['id_cerita'];
    $id_penulis = $_POST['id_penulis'];
    $id_user = $_SESSION['id'];

    $delete = mysqli_query($conn, "DELETE FROM baca_nanti WHERE id_cerita='$id_cerita' AND id_penulis='$id_penulis' AND id_user='$id_user'");

    if($delete) {
        ?>
        <script>
            document.location="cerita.php?id_cerita=<?=$id_cerita?>";
        </script>
        <?php
    }
} else if(isset($_POST['unpublish'])) {
    $id_cerita = $_POST['id_cerita'];
    $id_penulis = $_SESSION['id'];
  
    $update = mysqli_query($conn, "UPDATE cerita SET status='unpublished' WHERE id_cerita='$id_cerita' AND id_penulis='$id_penulis'");
  
    if($update) {
      ?>
      <script>
        document.location="add_story.php?alert_u=berhasil";
      </script>
      <?php
    } else {
      ?>
      <script>
        document.location="add_story.php?alert_u=gagal";
      </script>
      <?php
    }
  }
?>