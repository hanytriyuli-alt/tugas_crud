<?php 
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Program Studi</title>
</head>
<body>

<?php 
// Tambahkan bagian notifikasi di sini
if(isset($_GET['pesan'])){
    echo "<p style='color: green; font-weight: bold;'>";
    $pesan = $_GET['pesan'];
    if($pesan == "input_berhasil"){
        echo "Data Program Studi berhasil ditambahkan! ✅";
    }else if($pesan == "update_berhasil"){
        echo "Data Program Studi berhasil diperbarui! 🔄";
    }else if($pesan == "hapus_berhasil"){
        echo "Data Program Studi berhasil dihapus! 🗑️";
    }
    echo "</p>";
}
?>

<h2>Data Program Studi</h2>
<a href="tambah.php">Tambah Data Baru</a>
<br/><br/>
<table border="1">
    <tr>
        <th>No</th>
        <th>Prodi/Jurusan</th>
        <th>Kode Prodi</th>
        <th>Status</th>
        <th>Jenjang</th>
        <th>Kaprodi</th>
        <th>Fakultas</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $query = mysqli_query($koneksi, "SELECT * FROM prodi");
    while($data = mysqli_fetch_array($query)){
    ?>
    <tr>
        <td style="text-align: center;"><?php echo $no++; ?></td> 
        <td><?php echo $data['Prodi_jurusan']; ?></td>
        <td><?php echo $data['kode_prodi']; ?></td>
        <td><?php echo $data['Status']; ?></td>
        <td><?php echo $data['Jenjang']; ?></td>
        <td><?php echo $data['Kaprodi']; ?></td>
        <td><?php echo $data['Fakultas']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $data['id']; ?>">Edit</a> |
            <a href="hapus.php?id=<?php echo $data['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php
    } // Tutup while
    ?>
</table>

</body>
</html>