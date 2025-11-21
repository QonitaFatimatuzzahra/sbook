<?php
include "header2.php";
?>
        <div class="container">
            <div class="row justify-content-center">
              <div class="col-md-5 border mt-5 p-3 shadow">
              <form action="" method="POST" enctype="multipart/form-data">
                <h2 class="text-center text-black fw-bold">Register</h2>
                <div class="text-center">
                  <small class="text-success">Register your own account</small>
                </div>
                <hr>
                  <div class="mb-3">
                    <input type="text" class=" form-control" name="name" placeholder="Insert your Name" required autofocus>
                  </div>
                  <div class="mb-3">
                    <input type="text" class=" form-control" name="username" placeholder="Insert your Username" required autofocus>
                  </div>
                  <div class="mb-3">
                    <input type="email" class="form-control" name="email" placeholder="Insert your Email" required autocomplete="off">
                  </div>
                  <div class="mb-3">
                    <input type="password" class="form-control" name="password" placeholder="Insert your Password" required>
                    <input type="password" class="form-control mt-2" name="sec_password" placeholder="Confirm your Password" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label text-black">Profile picture</label>
                    <input type="file" class="form-control" name="pp" required>
                  </div>
                  <hr>
                  <button type="submit" class="btn float-end text-light" style="background-color:rgb(255, 87, 0);" name="submit">Submit</button>
                </div>
                </form>
              </div>
            </div>
               
                <?php
                include "koneksi.php";

if (isset($_POST ['submit'])){

        $name = $_POST ['name'];
        $username = $_POST ['username'];
        $email = $_POST ['email'];
        $password = $_POST['password'];
        $kon_password = $_POST['sec_password'];

        // untuk konfirmasi password
        if($password != $kon_password) {
          ?>
          <script>
            alert("Your password confirmation doesn't match!");
          </script>
          <?php
        } else {

          // cek email apakah sudah digunakan atau belum
        $cek_email = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
        $cek_email_2 = mysqli_num_rows($cek_email);

        if($cek_email_2 > 0) {
          ?>
          <script>
            alert("Upps, e-mail already in use!");
            document.location="daftar.php";
          </script>
          <?php
        } else {

        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $foto = $_FILES['pp']['name'];

        $file_tmp = $_FILES['pp']['tmp_name'];

        $new_name = $username . "-" . $foto;

        $lokasi = "assets/img/user/";

        move_uploaded_file($file_tmp, $lokasi . $new_name);

        $insert = mysqli_query($conn, "INSERT INTO user (name, username, email, password, foto) VALUES ('$name','$username','$email','$password','$new_name')");

        if($insert) {
          ?>
          <script>
            alert("Your account has been successfully created, please login!");
            document.location="login.php";
          </script>
          <?php
        }

        }  
}
}

?>
</body>
</html>