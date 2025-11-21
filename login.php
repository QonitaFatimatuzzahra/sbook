<?php
include "header2.php";
?>
        <div class="container">
          <div class="row justify-content-center mt-5">
            <div class="col-md-3 border p-3 shadow">
            <form action="t_login.php" method="POST">
                <h4 class="text-center text-black">Please login first</h4>
                <div class="text-center">
                  <small class="text-success">Insert your email and password</small>
                </div>
                <hr>
              <div class="mb-3">
                <input type="email" class=" form-control" name="email" placeholder="Insert your email" autocomplete="off" autofocus>
              </div>
              <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="Insert your password">
                </div>
                <hr>
                <button type="submit" class="btn float-end text-light" style="background-color:rgb(255, 87, 0);" name='submit'>Login</button>
              </div>
              </div>
              </form>
            </div>
            <div class="mt-4 text-center">
              <p>Don't have an account yet? <a href="daftar.php"> Register</a></p>
            </div>
          </div>
  </body>
  </html>