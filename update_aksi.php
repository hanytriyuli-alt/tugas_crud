<?php
include 'koneksi.php';
$id            = mysqli_real_escape_string($koneksi, $_POST['id']); // ID ini penting untuk WHERE
$prodi_jurusan = mysqli_real_escape_string($koneksi, $_POST['prodi_jurusan']);
$kode_prodi    = mysqli_real_escape_string($koneksi, $_POST['kode_prodi']);
$status        = mysqli_real_escape_string($koneksi, $_POST['status']);
$jenjang       = mysqli_real_escape_string($koneksi, $_POST['jenjang']);
$kaprodi       = mysqli_real_escape_string($koneksi, $_POST['kaprodi']);
$fakultas      = mysqli_real_escape_string($koneksi, $_POST['fakultas']);
$sql = "UPDATE prodi SET 
        Prodi_jurusan='$prodi_jurusan', 
        Kode_prodi='$kode_prodi', 
        Status='$status', 
        Jenjang='$jenjang', 
        Kaprodi='$kaprodi', 
        Fakultas='$fakultas' 
        WHERE Id='$id'";

if (mysqli_query($koneksi, $sql)) {
    header("location:index.php?pesan=update_berhasil");
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}
mysqli_close($koneksi);
?>