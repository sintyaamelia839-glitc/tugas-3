<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>

<h2>Tambah Data Mahasiswa</h2>

<form action="/mahasiswa_views/save" method="post">
    <p>
        <label>Name</label><br>
        <input type="text" name="name" required>
    </p>

    <p>
        <label>Major</label><br>
        <input type="text" name="major" required>
    </p>

    <p>
        <label>NIM</label><br>
        <input type="text" name="nim" required>
    </p>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="/mahasisw_views">Kembali</a>

</body>
</html>
