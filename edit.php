<?php
include 'koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM prodi WHERE Id='$id'");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Program Studi</title>
</head>
<body>
    <h2>Edit Data Program Studi</h2>
    <p><a href="index.php">Kembali ke Daftar Program Studi</a></p>

    <form method="POST" action="update_aksi.php">
        <table>
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

            <tr>
                <td>Prodi/Jurusan</td>
                <td><input type="text" name="prodi_jurusan" value="<?php echo $data['Prodi_jurusan']; ?>" required></td>
            </tr>
            <tr>
                <td>Kode Prodi</td>
                <td><input type="text" name="kode_prodi" value="<?php echo $data['kode_prodi']; ?>" required></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                    <select name="status" required>
                        <option value="aktif" <?php if($data['Status'] == 'aktif') echo 'selected'; ?>>Aktif</option>
                        <option value="tidak aktif" <?php if($data['Status'] == 'tidak aktif') echo 'selected'; ?>>Tidak Aktif</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Jenjang</td>
                <td><input type="text" name="jenjang" value="<?php echo $data['Jenjang']; ?>" required></td>
            </tr>
            <tr>
                <td>Kaprodi</td>
                <td><input type="text" name="kaprodi" value="<?php echo $data['Kaprodi']; ?>" required></td>
            </tr>
            <tr>
                <td>Fakultas</td>
                <td><input type="text" name="fakultas" value="<?php echo $data['Fakultas']; ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="UPDATE"></td>
            </tr>
        </table>
    </form>
</body>
</html>