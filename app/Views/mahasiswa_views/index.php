<!DOCTYPE html>
<html>
<head>
    <title>List Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>
<a href="/mahasiswa_views/add">Tambah Mahasiswa</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Name</th>
        <th>Major</th>
        <th>NIM</th>
    </tr>

    <?php if (!empty($mahasiswa_views)): ?>
        <?php foreach ($mahasiswa_views as $i => $m): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $m['name'] ?></td>
            <td><?= $m['major'] ?></td>
            <td><?= $m['nim'] ?></td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" align="center">Belum ada data</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>
