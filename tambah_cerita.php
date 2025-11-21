<?php
include "header2.php";
?>
<div class="container">
                <form action="" method="POST" style="background-color:rgba(255, 255, 255, 0.509); padding:10px; border-radius:10px;" class="mt-5 ">
                <h2 class="text-center text-light">ADD STORY</h2>
        <div class="mb-3">
                <select name="" id=""class="form-control">
                        <option> Pilih Kategori</option>
                        <option value="random"> Random</option>
                        <option value="romansa"> Romansa</option>
                        <option value="humor">  Humor</option>
                        <option value="horor"> Horor</option>
                        <option value="cerpen"> cerpen</option>
                </select>
        </div>
  <div class="mb-3">
    <label class="form-label text-light">Judul Cerita</label>
    <input type="text" class="form-control" name="judul_cerita" placeholder="Masukan judul">
  </div>
  <div class="mb-3">
    <label class="form-label text-light">Tulis Cerita</label>
    <input type="text" class="form-control" name="tulis_cerita" placeholder="Tulis Cerita">
  </div>
  <div class="mb-3">
    <label class="form-label text-light">Cover</label>
    <input type="file" class="form-control" name="foto">
  </div>
  <button type="submit" class="btn btn-secondary">Submit</button>
</div>
</form>
</body>
</html>