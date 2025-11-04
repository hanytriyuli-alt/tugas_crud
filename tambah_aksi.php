<?php
include 'koneksi.php';
$prodi_jurusan = mysqli_real_escape_string($koneksi, $_POST['prodi_jurusan']);
$kode_prodi    = mysqli_real_escape_string($koneksi, $_POST['kode_prodi']);
$status        = mysqli_real_escape_string($koneksi, $_POST['status']);
$jenjang       = mysqli_real_escape_string($koneksi, $_POST['jenjang']);
$kaprodi       = mysqli_real_escape_string($koneksi, $_POST['kaprodi']);
$fakultas      = mysqli_real_escape_string($koneksi, $_POST['fakultas']);
$sql = "INSERT INTO prodi (Prodi_jurusan, Kode_prodi, Status, Jenjang, Kaprodi, Fakultas) 
        VALUES ('$prodi_jurusan', '$kode_prodi', '$status', '$jenjang', '$kaprodi', '$fakultas')";

if (mysqli_query($koneksi, $sql)) {
    header("location:index.php?pesan=input_berhasil");
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}
mysqli_close($koneksi);
?>