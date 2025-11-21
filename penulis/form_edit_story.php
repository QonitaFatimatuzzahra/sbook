<?php
include 'header3.php';

if(isset($_GET['id_cerita'])) {
  $id_cerita = $_GET['id_cerita'];
  $id_penulis = $_GET['id_penulis'];

  $q = mysqli_query($conn, "SELECT * FROM cerita WHERE id_cerita='$id_cerita'");
  $da = mysqli_fetch_array($q);
}

?>

    <div class="container">
        <h2 class="text-center text-success fw-bold mt-5 ">"Let's make a story!"</h2>
        <details class="mt-5 text-danger">
          <summary><small class="text-danger">Alert!</small></summary>
          <small class="text-success">You can change everything in your story or add stories before the story is published in here, let's write!</small>
        </details>
        <hr>
        
                <form action="" method="POST" enctype="multipart/form-data" style="padding:10px; border-radius:10px;" class="mb-5">
                <div class="row mt-4">
                  <div class="col-md-3 mb-3 text-center">
                    <div class="form-label text-start text-secondary">Your story cover</div>
                          <img src="../assets/img/cover/<?php echo $da['cover']?>" alt="cover" style="width:100%;">
                          <input type="hidden" name="foto_lama" value="<?php echo $da['cover'] ?>">
                          <div class="text-start mt-2">
                            <input type="file" name="foto">
                            <small class="text-danger">*leave blank if you don't want to change</small>
                      </div>
                  </div>
                  <div class="col-md-9">
                    <input type="hidden" name="penulis" value="<?php echo $_SESSION['username']?>">
                    <input type="hidden" name="id_penulis" value="<?php echo $id_penulis?>">
                    <input type="hidden" name="id_cerita" value="<?php echo $id_cerita?>">
                  <div class="mb-3">
                    <div class="form-label text-secondary">Your story title</div>
                      <input type="text" class=" form-control" name="judul" placeholder="Insert your Storie's Title" value="<?php echo $da['judul_cerita'] ?>"  required>
                  </div>
                  <div class="mb-3">
                    <div class="row">
                      <div class="col-md-12">
                          <div class="form-label text-secondary">Create your own story categories</div>
                          <input type="text" class="form-control" name="kategori" value="<?php echo $da['kategori_cerita'] ?>">
                      </div>
                      </div> <!-- akhiran row -->
                </div>
               </div> <!-- akhiran colom -8 -->
                <br>
                <div class="mb-2">
                  <textarea name="cerita" id="" cols="30" rows="10" style="height:1200px;" class="form-control" placeholder="Insert your Story" required autofocus><?php echo $da['isi_cerita'] ?></textarea>
                </div>
                
                <div class="row">
                  <div class="col-md-5">
                    <div class="d-grid gap-2">
                    <input type="submit" class="btn btn-warning text-light" name="edit" value="Save">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="d-grid gap-2">
                    <input type="submit" class="btn btn-success text-light" name="publish" value="Publish">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="d-grid gap-2">
                    <input type="submit" class="btn btn-danger text-light" name="hapus" value="Hapus" onclick="return confirm('Are you sure you want to delete this story?')">
                    </div>
                  </div>
                  </div>
                </div> <!-- akhiran row -->
              </form>
            </div> <!-- akhiran container -->

<?php
include "../koneksi.php";

// jika tombol save dipencet
if (isset($_POST['edit'])){
  $kategori = $_POST['kategori'];
  $judul = $_POST['judul'];
  $penulis = $_POST['penulis'];
  $id_penulis = $_POST['id_penulis'];
  $id_cerita = $_POST['id_cerita'];
  $isi = $_POST['cerita'];
  $foto_lama = $_POST['foto_lama'];
  $cover = $_FILES['foto']['name'];

  // jika foto tidak diperbarui
  if($cover == "") {

    $update = mysqli_query($conn, "UPDATE cerita SET kategori_cerita='$kategori', judul_cerita='$judul', isi_cerita='$isi' WHERE id_penulis='$id_penulis' AND id_cerita='$id_cerita'");

    if($update) {
      ?>
      <div class="container">
      <div class="p bg-success text-light text-center p-2 mb-5">Story updated successfully!</div>
    </div>
      <?php
    } else {
      ?>
      <div class="container">
      <div class="p bg-success text-light text-center p-2 mb-5">Story failed to update!</div>
    </div>
      <?php
    }

  // jika foto diperbarui 
  } else {
 
    unlink("../assets/img/cover/$foto_lama");

    $file_tmp = $_FILES['foto']['tmp_name'];

    $new_name = $judul . "-" . $cover;

    $lokasi = "../assets/img/cover/";

    move_uploaded_file($file_tmp, $lokasi . $new_name);

    // masukan jika ada kategori baru
    $cek = mysqli_query($conn, "SELECT * FROM kategori WHERE kategori='$kategori'");
    $hitung = mysqli_num_rows($cek);

    if($hitung == 0) {
      $insert = mysqli_query($conn, "INSERT INTO kategori (kategori) VALUES ('$kategori')");
    } else {
      echo "";
    }

    $update = mysqli_query($conn, "UPDATE cerita SET kategori_cerita='$kategori', judul_cerita='$judul', isi_cerita='$isi', cover='$new_name' WHERE id_penulis='$id_penulis' AND id_cerita='$id_cerita'");

  if($update) {
    ?>
    <div class="container">
      <div class="p bg-success text-light text-center p-2 mb-5">Story saved successfully!</div>
    </div>
    <?php
  } else {
    ?>
    <div class="container">
      <div class="p bg-danger text-light text-center p-2 mb-5">Story failed to save</div>
    </div>
    <?php
  }
}

// jika tombol publsih dipencet
} else if (isset($_POST['publish'])) {

  $id_cerita = $_POST['id_cerita'];
  $id_penulis = $_POST['id_penulis'];
  $tanggal = date("d F Y");
  $foto_lama = $_POST['foto_lama'];
  $cover = $_FILES['foto']['name'];

  // jika cover tidak diperbarui
  if($cover == "") {

    $update = mysqli_query($conn, "UPDATE cerita SET status='published', tanggal_publish='$tanggal' WHERE id_cerita='$id_cerita' AND id_penulis='$id_penulis'");

  if($update) {
    ?>
    <script>
      document.location="add_story.php?alert=berhasil";
    </script>
    <?php
  } else {
    ?>
    <script>
      document.location="add_story.php?alert=gagal";
    </script>
    <?php
  }

  // jika cover diperbarui
  } else {

  unlink("../assets/img/cover/$foto_lama");

  $file_tmp = $_FILES['foto']['tmp_name'];

  $new_name = $judul . "-" . $cover;

  $lokasi = "../assets/img/cover/";

  move_uploaded_file($file_tmp, $lokasi . $new_name);

  $update = mysqli_query($conn, "UPDATE cerita SET status='published', tanggal_publsih='$tanggal' WHERE id_cerita='$id_cerita' AND id_penulis='$id_penulis'");

  if($update) {
    ?>
    <script>
      document.location="add_story.php?alert=berhasil";
    </script>
    <?php
  } else {
    ?>
    <script>
      document.location="add_story.php?alert=gagal";
    </script>
    <?php
  }
}
} else if(isset($_POST['hapus'])) {

  $id_cerita = $_POST['id_cerita'];
  $id_penulis = $_POST['id_penulis'];
  $foto_lama = $_POST['foto_lama'];

  unlink("../assets/img/cover/$foto_lama");

  $hapus = mysqli_query($conn, "DELETE FROM cerita WHERE id_cerita='$id_cerita' AND id_penulis='$id_penulis'");

  if($hapus) {

    $hapus_reader = mysqli_query($conn, "DELETE FROM reader WHERE id_cerita='$id_cerita' AND id_penulis='$id_penulis'");
    $hapus_suka = mysqli_query($conn, "DELETE FROM suka WHERE id_cerita='$id_cerita' AND id_penulis='$id_penulis'");
    $hapus_komen = mysqli_query($conn, "DELETE FROM komen WHERE id_cerita='$id_cerita' AND id_penulis='$id_penulis'");

    if($hapus_komen) {
      ?>
      <script>
        document.location="add_story.php?alert_h=berhasil";
      </script>
      <?php
    } else {
      ?>
      <script>
        document.location="add_story.php?alert_h=gagal";
      </script>
      <?php
    }

  } else {
    echo "gagal";
  }

}

?>

</body>
</html>