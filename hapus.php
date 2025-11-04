<?php
include 'koneksi.php';
$id = $_GET['id'];
$sql = "DELETE FROM prodi WHERE Id='$id'";

if (mysqli_query($koneksi, $sql)) {
    header("location:index.php?pesan=hapus_berhasil");
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}
mysqli_close($koneksi);
?>