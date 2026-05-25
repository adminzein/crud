<?php
require 'config.php';
require 'header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $jenis = $_POST['jenis_kelamin'];
    $kelas = trim($_POST['kelas']);
    $tempat = trim($_POST['tempat_lahir']);
    $tanggal = trim($_POST['tanggal_lahir']);
    $alamat = trim($_POST['alamat']);
    $email = trim($_POST['email']);
    $telepon = trim($_POST['telepon']);

    if ($nis === '' || $nama === '' || $kelas === '') {
        $errors[] = 'NIS, Nama, dan Kelas wajib diisi.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO siswa (nis,nama,jenis_kelamin,kelas,tempat_lahir,tanggal_lahir,alamat,email,telepon) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssssss',$nis,$nama,$jenis,$kelas,$tempat,$tanggal,$alamat,$email,$telepon);
        if ($stmt->execute()) {
            header('Location: index.php?msg=' . urlencode('Siswa berhasil ditambahkan'));
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data: ' . $stmt->error;
        }
    }
}
?>

<h2>Tambah Siswa</h2>

<?php if(!empty($errors)): ?>
  <div class="msg"><?php echo implode('<br>', $errors); ?></div>
<?php endif; ?>

<form method="post">
  <label>NIS <input type="text" name="nis" required></label>
  <label>Nama <input type="text" name="nama" required></label>
  <label>Jenis Kelamin
    <select name="jenis_kelamin" required>
      <option value="L">L</option>
      <option value="P">P</option>
    </select>
  </label>
  <label>Kelas <input type="text" name="kelas" required></label>
  <label>Tempat Lahir <input type="text" name="tempat_lahir"></label>
  <label>Tanggal Lahir <input type="date" name="tanggal_lahir"></label>
  <label>Alamat <textarea name="alamat"></textarea></label>
  <label>Email <input type="text" name="email"></label>
  <label>Telepon <input type="text" name="telepon"></label>
  <input type="submit" value="Simpan">
</form>

<?php require 'footer.php'; ?>
