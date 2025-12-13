<?php

require_once(__DIR__ . '/../../config/database.php');

$db = new Database(); 
$conn = $db->getConnection(); 

$sql_query = "SELECT * FROM data_barang"; 
$result = $db->query($sql_query); 
?>

<h2>Daftar Barang</h2>
<a class="btn" href="index.php?page=user/add">+ Tambah Barang</a>

<table class="table">
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($r = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td>
                <?php 
                    $gambar_path_db = $r['gambar'];
                ?>
                <?php if (!empty($gambar_path_db)): ?>
                    <img src="<?= htmlspecialchars($gambar_path_db) ?>" width="80" alt="Gambar Barang">
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($r['nama']) ?></td>
            <td><?= htmlspecialchars($r['kategori']) ?></td>
            <td><?= number_format($r['harga_beli'], 0, ',', '.') ?></td>
            <td><?= number_format($r['harga_jual'], 0, ',', '.') ?></td>
            <td><?= (int)$r['stok'] ?></td>
            <td>
                <a href="index.php?page=user/edit&id=<?= $r['id_barang'] ?>">Edit</a> |
                <a href="index.php?page=user/delete&id=<?= $r['id_barang'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="8">Belum ada data</td></tr>
        <?php endif; ?>
    </tbody>
</table>