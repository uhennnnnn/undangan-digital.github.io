<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tamu WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Tamu</title>
</head>
<body>

<h2>Edit Tamu</h2>

<form method="POST">
  <input type="text" name="nama" value="<?= $d['nama'] ?>" required><br><br>
  <input type="text" name="alamat" value="<?= $d['alamat'] ?>" required><br><br>

  <button type="submit" name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
  $nama = $_POST['nama'];
  $alamat = $_POST['alamat'];

  mysqli_query($conn, "UPDATE tamu SET nama='$nama', alamat='$alamat' WHERE id='$id'");

  echo "<script>
    alert('Berhasil diupdate!');
    window.location='dashboard.php';
  </script>";
}
?>

</body>
</html>