<?php
include "../koneksi.php";

if(isset($_GET['id_cerita'])){
        $id_cerita=$_GET['id_cerita'];

$hapus=mysqli_query($conn,"DELETE FROM cerita WHERE id_cerita = $id_cerita");

if($hapus){
        ?>
        <script>
                alert("Berhasil dihapus");
                document.location"form_edit_story.php";
        </script>
        <?php
}
}
?>