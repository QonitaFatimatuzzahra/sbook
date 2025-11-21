<!DOCTYPE html>
<html lang="en">
<head>
	<title>S-BOOKS</title>
	<style>

	.jenis h2 {

	color:white;
	font-size:50px;
	width:200px;
	margin:auto;
	height:80px;
	font-family:'Reggae One';

	}	

	.thumbnail {

		background-color:rgba(128, 128, 128, 0.205);
		border-color:grey;

	}

	.thumbnail .caption {

		color: white;

	} 

	.btn {

		background-color:grey;
		border-color:grey;
	}

	.caption a:hover {

		background-color:rgb(99, 99, 99);
		border-color:rgb(99, 99, 99);

	}

	</style>
</head>
<body>
<div class="jenis">
		<h2>SELAMAT DATANG DI S-BOOKS</h2>
</div>
<div class="row">
	<?php $query = $connection->query("SELECT * FROM cerita JOIN kategori USING(id_cerita)"); while ($row = $query->fetch_assoc()): ?>
			<div class="col-xs-6 col-md-3">
				<div class="thumbnail">
					<a href="admin/cover/<?=$row['cover']?>" class="fancybox">
						<img src="admin/cerita/<?=$row['cover']?>" style="height:250px; width:100%" alt="<?=$row['judul_cerita']?>">
					</a>
					<div class="caption text-center">
						<h4><?=$row["kategori_cerita"]?></h4>
						<h5><?=$row["judul_cerita"]?> <?=$row["penulis"]?></h5>
						<p>
							<br>
							<a href="<?=($row['status']) ? "?page=transaksi&id=$row[id_cerita]" : "#" ?>" class="btn btn-primary" <?=($row['status']) ?: "disabled" ?>>Baca Sekarang</a>
							<br>
						</p>
					</div>
				</div>
			</div>
	<?php endwhile; ?>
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