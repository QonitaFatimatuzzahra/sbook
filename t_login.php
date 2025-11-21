<?php
session_start();

include "koneksi.php";

if(isset($_POST['submit'])) {
	$email = $_POST['email'];
	$password = $_POST['password'];
}

$cek_pas = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
$hitung = mysqli_num_rows($cek_pas);

if($hitung > 0) {

	$ambil_password = mysqli_fetch_array($cek_pas);
	$kon_pass = password_verify($password, $ambil_password['password']);

	if($kon_pass) {
		$_SESSION['status'] = true;
		$_SESSION['id'] = $ambil_password['id_user'];
		$_SESSION['email'] = $ambil_password['email'];
		$_SESSION['username'] = $ambil_password['username'];

		?>
		<script>
			document.location="penulis/index2.php";
		</script>
		<?php
	} else {
		?>
		<script>
			alert("passwords do not match");
			document.location="login.php";
		</script>
		<?php
	}

} else {
	?>
	<script>
		alert("e-mail not registered!");
		document.location="login.php";
	</script>
	<?php
}


?>