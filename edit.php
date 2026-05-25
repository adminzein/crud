<?php
require 'config.php';
require 'header.php';
$id = isset($_GET['id'])? intval($_GET['id']):0;
if(!$id){
    echo '<p>ID tidak valid.</p>';
    require 'footer.php';
    exit;
}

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
        $stmt = $conn->prepare("UPDATE siswa SET nis=?,nama=?,jenis_kelamin=?,kelas=?,tempat_lahir=?,tanggal_lahir=?,alamat=?,email=?,telepon=? WHERE id=?");
        $stmt->bind_param('sssssssssi',$nis,$nama,$jenis,$kelas,$tempat,$tanggal,$alamat,$email,$telepon,$id);
        if ($stmt->execute()) {
            header('Location: index.php?msg=' . urlencode('Data siswa diperbarui'));
            exit;
        } else {
            $errors[] = 'Gagal memperbarui: ' . $stmt->error;
        }
    }
}

// ambil data
$stmt = $conn->prepare("SELECT * FROM siswa WHERE id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    echo '<p>Data tidak ditemukan.</p>';
    require 'footer.php';
    exit;
}
$row = $res->fetch_assoc();
?>

<h2>Edit Siswa</h2>

<?php if(!empty($errors)): ?>
  <div class="msg"><?php echo implode('<br>', $errors); ?></div>
<?php endif; ?>

<form method="post">
  <label>NIS <input type="text" name="nis" value="<?php echo htmlspecialchars($row['nis']); ?>" required></label>
  <label>Nama <input type="text" name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>" required></label>
  <label>Jenis Kelamin
    <select name="jenis_kelamin" required>
      <option value="L" <?php if($row['jenis_kelamin']=='L') echo 'selected'; ?>>L</option>
      <option value="P" <?php if($row['jenis_kelamin']=='P') echo 'selected'; ?>>P</option>
    </select>
  </label>
  <label>Kelas <input type="text" name="kelas" value="<?php echo htmlspecialchars($row['kelas']); ?>" required></label>
  <label>Tempat Lahir <input type="text" name="tempat_lahir" value="<?php echo htmlspecialchars($row['tempat_lahir']); ?>"></label>
  <label>Tanggal Lahir <input type="date" name="tanggal_lahir" value="<?php echo htmlspecialchars($row['tanggal_lahir']); ?>"></label>
  <label>Alamat <textarea name="alamat"><?php echo htmlspecialchars($row['alamat']); ?></textarea></label>
  <label>Email <input type="text" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"></label>
  <label>Telepon <input type="text" name="telepon" value="<?php echo htmlspecialchars($row['telepon']); ?>"></label>
  <input type="submit" value="Simpan Perubahan">
</form>

<?php require 'footer.php'; ?>
