<?php
include 'header3.php';

if(isset($_GET['id_penulis'])) {
  $id_penulis = $_GET['id_penulis'];
}
?>
        <div class="container">

        <h2 class="text-center text-success fw-bold mt-5 ">"Let's make a story!"</h2>
        
        <hr>

                <form action="" method="POST" enctype="multipart/form-data" style="padding:10px; border-radius:10px;" class="mt-5 mb-5">
                <hr>
                <div class="row mt-4">
                  <div class="col-md-4">
                    <div class="mb-3">
                        <div class="form-label">
                          <p class="text-secondary">Insert your Storie's Cover</p>
                        </div>
                      <input type="file" class="form-control" name="foto" required>
                    </div>
                  </div>
                  <div class="col-md-8">
                  <input type="hidden" name="penulis" value="<?php echo $_SESSION['username']?>">
                  <input type="hidden" name="id_penulis" value="<?php echo $id_penulis?>">
                    <div class="mb-5">
                      <input type="text" class=" form-control" name="judul" placeholder="Insert your Storie's Title"  required autofocus>
                    </div>
                    <div class="mb-3">
                      <div class="row">
                      <div class="col-md-12">
                          <div class="form-label text-secondary">Create your own story categories</div>
                          <input type="text" class="form-control" name="kategori">
                      </div>
                      </div> <!-- akhiran row -->
                    </div>
                      </div>
                    </div>
                <br>
                <div class="mb-2">
                  <textarea name="cerita" id="" cols="30" rows="10" style="height:1200px;" class="form-control" placeholder="Write your story here" required></textarea>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning text-light" name="simpan">Save</button> 
                    </div>
                  </div>
                </div>
              </div>
              </form>
                        </div> <!-- akhiran container -->
<?php
include "../koneksi.php";

if (isset($_POST ['simpan'])){
  $judul = $_POST['judul'];
  $kategori = $_POST['kategori'];
  $penulis = $_POST['penulis'];
  $id_penulis = $_POST['id_penulis'];
  $isi = $_POST['cerita'];
  $cover = $_FILES['foto']['name'];

  $file_tmp = $_FILES['foto']['tmp_name'];

  $new_name = $judul . "-" . $cover;

  $lokasi = "../assets/img/cover/";

  move_uploaded_file($file_tmp, $lokasi . $new_name);

  $insert = mysqli_query($conn, "INSERT INTO cerita (id_penulis, kategori_cerita, judul_cerita, isi_cerita, penulis, cover, status) VALUES ('$id_penulis','$kategori','$judul','$isi','$penulis','$new_name','unpublished')");

  if($insert) {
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

?>
</body>
</html>