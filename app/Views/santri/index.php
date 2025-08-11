<h2>Data Santri</h2>
<a href="/santri/create">Tambah Data</a> | <a href="/dashboard">Kembali</a>
<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Tempat Lahir</th>
    <th>Tgl Lahir</th>
    <th>Alamat</th>
    <th>Nama Wali</th>
    <th>Aksi</th>
</tr>
<?php foreach($santri as $row): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['tempat_lahir'] ?></td>
    <td><?= $row['tgl_lahir'] ?></td>
    <td><?= $row['alamat'] ?></td>
    <td><?= $row['nama_wali'] ?></td>
    <td>
        <a href="/santri/edit/<?= $row['id'] ?>">Edit</a> | 
        <a href="/santri/delete/<?= $row['id'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
