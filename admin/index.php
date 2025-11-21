<!DOCTYPE html>
<html lang="en">
<head>
	<title>S-BOOKS</title>

	<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <script src="../assets/js/jquery.min.js"></script>
    <!-- Optional, Add fancyBox for media, buttons, thumbs -->
    <link rel="stylesheet" href="../assets/fancybox/source/jquery.fancybox.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="../assets/fancybox/source/helpers/jquery.fancybox-buttons.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="../assets/fancybox/source/helpers/jquery.fancybox-thumbs.css" type="text/css" media="screen" />
    <script type="text/javascript" src="../assets/fancybox/source/jquery.fancybox.pack.js"></script>
    <script type="text/javascript" src="../assets/fancybox/source/helpers/jquery.fancybox-buttons.js"></script>
    <script type="text/javascript" src="../assets/fancybox/source/helpers/jquery.fancybox-media.js"></script>
    <script type="text/javascript" src="../assets/fancybox/source/helpers/jquery.fancybox-thumbs.js"></script><!-- Optional, Add mousewheel effect -->
    <script type="text/javascript" src="../assets/fancybox/lib/jquery.mousewheel-3.0.6.pack.js"></script>
	<style>

.panel {

background-color:rgba(128, 128, 128, 0.205);
border-color:grey;
margin:auto;

}

        .header{

background-color:grey;
border:1px solid;
border-color:grey;
border-radius:5px;

}

.header h3 {
    
    color:white;
    font-family:'Reggae One';
    
}

.panel-body {
    
    color:white;
    
}

.panel-body .btn {
    
    background-color:grey;
    border-color:grey;
    
}

.panel-footer {

    background-color:grey;
    border-color:grey;
    border-radius:3px;

}
    </style>
</head>
<body>
	

<?php
include "koneksi.php";
$update = (isset($_GET['action']) AND $_GET['action'] == 'update') ? true : false;
if ($update) {
	$sql = $connection->query("SELECT * FROM cerita WHERE id_cerita='$_GET[key]'");
	$row = $sql->fetch_assoc();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$err = false;
	$file = $_FILES['gambar']['name'];
	if ($update) {
		if ($file) {
			$x = explode('.', $_FILES['gambar']['name']);
			$file_name = date("dmYHis").".".strtolower(end($x));
			if (! move_uploaded_file($_FILES['gambar']['tmp_name'], "../admin/cover/".$file_name)) {
				echo alert("Upload File Gagal!", "?admin=cerita");
				$err = true;
			}
			@unlink("../admin/cover/".$row["gambar"]);
		} else {
			$file_name = $row["gambar"];
		}
	} else {
		if (!$file) {
			echo alert("File gambar tidak ada!", "?admin=cerita");
			$err = true;
		}
		$x = explode('.', $_FILES['gambar']['name']);
		$file_name = date("dmYHis").".".strtolower(end($x));
		if (! move_uploaded_file($_FILES['gambar']['tmp_name'], "../admin/cover/".$file_name)) {
			echo alert("Upload File Gagal!", "?admin=cerita");
			$err = true;
		}
	}
	if ($update) {
		$sql = "UPDATE cerita SET id_cerita='$_POST[id_cerita]', kategori_cerita='$_POST[kategori_cerita]', judul_cerita='$_POST[judul_cerita]', penulis='$_POST[penulis]', cover='$file_name', tulis_cerita='$_POST[tulis_cerita]' WHERE id_cerita='$_GET[key]'";
	} else {
		$sql = "INSERT INTO cerita VALUES (NULL, '$_POST[id_cerita]', '$_POST[kategori_cerita]', '$_POST[judul_cerita]', '$_POST[penulis]', '$file_name', '$_POST[tulis_cerita]')";
	}
	if (!$err) {
	  if ($connection->query($sql)) {
	    echo alert("Berhasil!", "?admin=cerita");
	  } else {
			echo alert("Gagal!", "?admin=cerita");
	  }
	}
}
if (isset($_GET['action']) AND $_GET['action'] == 'delete') {
  $connection->query("DELETE FROM cerita WHERE id_cerita='$_GET[key]'");
	echo alert("Berhasil!", "?admin=cerita");
}
?>
<div class="row">
	<div class="col-md-4 hidden-print">
	    <div class="panel panel-<?= ($update) ? "warning" : "info" ?>">
		<div class="header">
			<div class="panel-heading"><h3 class="text-center"><?= ($update) ? "EDIT" : "TAMBAH" ?></h3></div>
		</div>
	        <div class="panel-body">
	            <form action="<?=$_SERVER['REQUEST_URI']?>" method="POST" enctype="multipart/form-data">
	                <div class="form-group">
	                    <label for="id_cerita">KATEGORI</label>
				<select class="form-control" name="id_cerita">
				<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <ul class="nav navbar-nav navbar-right">
                        <li><a href="?admin=index"> Beranda <span class="sr-only">(current)</span></a></li>
				<li class="dropdown">
                          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> Kategori <span class="caret"></span></a>
                          <ul class="dropdown-menu">
                            <li><a href="?admin=cerpen">Cerpen</a></li>
			    <li><a href="?admin=dongeng">Dongeng</a></li>
			    <li><a href="?admin=romansa">Romansa</a></li>
			    <li><a href="?admin=random">Random</a></li>
			    </ul>
                        </li>
				<?php $query = $connection->query("SELECT * FROM cerita"); while ($data = $query->fetch_assoc()): ?>
				<option value="<?=$data["id_cerita"]?>" <?= (!$update) ?: (($row["id_cerita"] != $data["id_cerita"]) ?: 'selected="on"') ?>><?=$data["cerita"]?></option>
				<?php endwhile; ?>
				</select>
	                </div>
	                
	                    <label for="status">Status</label>
				<select class="form-control" name="status">
				<option>---</option>
				<option value="0" <?= (!$update) ?: (($row["status"] != 0) ?: 'selected="on"') ?>>Empty</option>
				<option value="1" <?= (!$update) ?: (($row["status"] != 1) ?: 'selected="on"') ?>>Ready</option>
											</select>
	                </div>
					<div class="form-group">
	                    <label for="cover">Gambar</label>
	                    <input type="file" name="cover" class="form-control">
			                <?php if ($update): ?>
												<span class="help-block">*) Kosongkan jika tidak diubah</span>
											<?php endif; ?>
	                </div>
	                <button type="submit" class="btn btn-<?= ($update) ? "warning" : "info" ?> btn-block">Simpan</button>
	                <?php if ($update): ?>
										<a href="?page=cerita" class="btn btn-info btn-block">Batal</a>
									<?php endif; ?>
	            </form>
	        </div>
	    </div>
	</div>
	<div class="col-md-8">
	    <div class="panel panel-info">
			<div class="header">
				<div class="panel-heading"><h3 class="text-center">DAFTAR CERITA</h3></div>
			</div>
	        <div class="panel-body">
	            <table class="table table-condensed">
	                <thead>
	                    <tr>
	                        <th>Id Cerita</th>
	                        <th>Kategori</th>
	                        <th>Judul</th>
	                        <th>Penulis</th>
	                        <th>Aksi</th>
	                        <th class="hidden-print"></th>
	                    </tr>
	                </thead>
	                <tbody>
	                    <?php $no = 1; ?>
	                    <?php if ($query = $connection->query("SELECT * FROM cerita JOIN judul_cerita USING(id_cerita)")): ?>
	                        <?php while($row = $query->fetch_assoc()): ?>
	                        <tr>
	                            <td><?=$no++?></td>
															<td><?=$row['id_cerita']?></td>
															<td><?=$row['judul_cerita']?></td>
															<td><span class="label label-<?=($row['status']) ? "success" : "danger" ?>"><?=($row['status']) ? "Tersedia" : "Tidak Tersedia" ?></span></td>
	                            <td class="hidden-print">
	                                <div class="btn-group">
	                                    <a href="../admin/cover/<?=$row['cover']?>" class="btn btn-info btn-xs fancybox">Lihat</a>
	                                    <a href="?page=cerita&action=update&key=<?=$row['id_cerita']?>" class="btn btn-warning btn-xs">Edit</a>
	                                    <a href="?page=cerita&action=delete&key=<?=$row['id_cerita']?>" class="btn btn-danger btn-xs">Hapus</a>
	                                </div>
	                            </td>
	                        </tr>
	                        <?php endwhile ?>
	                    <?php endif ?>
	                </tbody>
	            </table>
	        </div>
			    <div class="panel-footer hidden-print">
			        <a onClick="window.print();return false" class="btn btn-primary"><i class="glyphicon glyphicon-print"></i></a>
			    </div>
	    </div>
	</div>
</div>

<script type="text/javascript">
$(document).ready(function(){
	$(".fancybox").fancybox({
		openEffect  : 'none',
		closeEffect : 'none',
		iframe : {
			preload: false
		}
	});
	$(".various").fancybox({
		maxWidth    : 800,
		maxHeight    : 600,
		fitToView    : false,
		width        : '70%',
		height        : '70%',
		autoSize    : false,
		closeClick    : false,
		openEffect    : 'none',
		closeEffect    : 'none'
	});
	$('.fancybox-media').fancybox({
		openEffect  : 'none',
		closeEffect : 'none',
		helpers : {
			media : {}
		} 
	});
});
</script>
</body>
</html> 