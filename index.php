<?php
require 'config.php';
require 'header.php';

// paging sederhana
$limit = 10;
$page = isset($_GET['page'])? max(1,intval($_GET['page'])):1;
$offset = ($page-1)*$limit;

// search
$search = isset($_GET['q'])? $conn->real_escape_string($_GET['q']):'';
$where = '';
if ($search !== '') {
    $where = "WHERE nis LIKE '%$search%' OR nama LIKE '%$search%'";
}

// total
$res_total = $conn->query("SELECT COUNT(*) as cnt FROM siswa $where");
$total = $res_total->fetch_assoc()['cnt'];
$pages = ceil($total/$limit);

$sql = "SELECT * FROM siswa $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<form method="get" style="margin-bottom:12px">
  <input type="text" name="q" placeholder="Cari NIS atau Nama" value="<?php echo htmlspecialchars($search); ?>">
  <input type="submit" value="Cari">
</form>

<?php if(isset($_GET['msg'])): ?>
  <div class="msg"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>

<table>
  <tr>
    <th>#</th>
    <th>NIS</th>
    <th>Nama</th>
    <th>JK</th>
    <th>Kelas</th>
    <th>Telepon</th>
    <th>Aksi</th>
  </tr>
<?php if($result && $result->num_rows>0): ?>
  <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo htmlspecialchars($row['nis']); ?></td>
      <td><?php echo htmlspecialchars($row['nama']); ?></td>
      <td><?php echo $row['jenis_kelamin']; ?></td>
      <td><?php echo htmlspecialchars($row['kelas']); ?></td>
      <td><?php echo htmlspecialchars($row['telepon']); ?></td>
      <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
<?php else: ?>
  <tr><td colspan="7">Belum ada data.</td></tr>
<?php endif; ?>
</table>

<?php if($pages>1): ?>
  <p>Halaman:
  <?php for($p=1;$p<=$pages;$p++): ?>
    <a href="?page=<?php echo $p; ?><?php if($search!=='') echo '&q='.urlencode($search); ?>"><?php echo $p; ?></a>
  <?php endfor; ?>
  </p>
<?php endif; ?>

<?php require 'footer.php'; ?>
