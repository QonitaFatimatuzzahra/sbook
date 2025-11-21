<?php
session_start();

include "../koneksi.php";
$_SESSION = [];
session_unset();
session_destroy();

header("Location:../index.php");
?>