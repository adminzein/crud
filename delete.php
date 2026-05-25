<?php
require 'config.php';
$id = isset($_GET['id'])? intval($_GET['id']):0;
if($id){
    $stmt = $conn->prepare("DELETE FROM siswa WHERE id=?");
    $stmt->bind_param('i',$id);
    $stmt->execute();
}
header('Location: index.php?msg=' . urlencode('Data dihapus'));
exit;
