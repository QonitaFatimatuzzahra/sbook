<?php
include "koneksi.php";

session_start();

if (!isset($_SESSION["username"])) {
    echo "Anda harus login dulu <br><a href = 'login.php'>Klik disini </a>";
    exit;
}
    if(isset($_GET['id_user'])) {
        $id = $_GET['id_user'];

        $query = mysqli_query($conn, "SELECT * FROM administrasi WHERE id_user='$id'");
        $data = mysqli_fetch_array($query);
}

$data=$_SESSION["data"];

if ($data!=1) {
    echo "Anda tidak punya akses pada halaman admin";
    exit;
}

$id_user=$_SESSION["id_user"];
$username=$_SESSION["username"];
$nama=$_SESSION["nama"];
$email=$_SESSION["email"];
?>

<!DOCTYPE html>
<html>
    <head>
        <!-- Load file CSS Bootstrap offline -->
        <link rel="stylesheet"
        href="bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="jumbotron text-center">
        <h2>Selamat Datang di Halaman Administrator</h2>
        <h4>Halaman ini hanya dapat diakses oleh user admin</h4>
        <p>Nama : <?php echo $nama; ?></p>
        <p>Username : <?php echo $username; ?></p>
        <p>Email : <?php echo $email; ?></p>

        <a href="logout.php" class="btn btn-warning" role="button">Logout</a>
</div>

</body>
</html>