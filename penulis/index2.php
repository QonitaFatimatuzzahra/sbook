<?php
include "../koneksi.php";
include "header.php";
?>

<div class="container p-3">
        <br>
        <?php
        // untuk mengikuti
        include "mengikuti.php";

        // untuk user yang suka
        include "rekomendasi.php";

        // untuk favorite
        include "favorite.php";

        // untuk up to date
        include "up_to_date.php";

        // untuk cerita lainnya
        include "cerita_lainnya.php";
        ?>
</div>
        
</body>
</html>