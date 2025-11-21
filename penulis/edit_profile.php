<?php
include "header3.php";
include "../koneksi.php";

$id_user = $_SESSION['id'];

$query = mysqli_query($conn, "SELECT * FROM user WHERE id_user='$id_user'");
$data = mysqli_fetch_array($query);
?>
        <div class="container">
            <div class="row justify-content-center">
              <div class="col-md-5 border mt-5 p-3 shadow">
              <form action="" method="POST" enctype="multipart/form-data">
                <div class="text-center">
                  <small class="text-success">Make your account better</small>
                </div>
                <hr>
                  <div class="mb-3">
                    <input type="text" class=" form-control" name="name" placeholder="Insert your Name" value="<?php echo $data['name'] ?>" required autofocus>
                  </div>
                  <div class="mb-3">
                    <input type="text" class=" form-control" name="username" placeholder="Insert your Username" value="<?php echo $data['username'] ?>" required autofocus>
                  </div>
                  <div class="mb-3">
                    <input type="email" class="form-control" name="email" placeholder="Insert your Email" value="<?php echo $data['email'] ?>" required autocomplete="off">
                  </div>
                  <div class="mb-3">
                    <input type="text" class="form-control" name="bio" placeholder="Insert your Bio" value="<?php echo $data['bio'] ?>">
                  </div>
                  <div class="mb-3">
                    <input type="text" class="form-control" name="tautan" placeholder="Put your social media link here" value="<?php echo $data['tautan']?>">
                  </div>
                  <hr>
                  <button type="submit" class="btn float-end text-light" style="background-color:rgb(255, 87, 0);" name="submit">Submit</button>
                </div>
                </form>
              </div>
            </div>

            <?php
            if(isset($_POST['submit'])) {
                $name = $_POST ['name'];
                $username = $_POST ['username'];
                $email = $_POST ['email'];
                $bio = $_POST['bio'];
                $tautan = $_POST['tautan'];

                $update = mysqli_query($conn, "UPDATE user SET name='$name', username='$username',email='$email',bio='$bio',tautan='$tautan' WHERE id_user='$id_user'");

                if($update) {
                    ?>
                    <script>
                        document.location="profile.php";
                    </script>
                    <?php
                }
            }
            ?>