<h2>Edit Santri</h2>
<form method="post" action="/santri/edit/<?= $santri['id'] ?>">
    Nama: <input type="text" name="nama" value="<?= $santri['nama'] ?>"><br><br>
    Tempat Lahir: <input type="text" name="tempat_lahir" value="<?= $santri['tempat_lahir'] ?>"><br><br>
    Tanggal Lahir: <input type="date" name="tgl_lahir" value="<?= $santri['tgl_lahir'] ?>"><br><br>
    Alamat: <textarea name="alamat"><?= $santri['alamat'] ?></textarea><br><br>
    Nama Wali: <input type="text" name="nama_wali" value="<?= $santri['nama_wali'] ?>"><br><br>
    <button type="submit">Update</button>
</form>
<a href="/santri">Kembali</a>
