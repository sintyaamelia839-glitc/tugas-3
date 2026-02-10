<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
</head>
<body>

<h1><?= $title ?></h1>

<ul>
    <?php foreach ($berita as $b): ?>
        <li>
            <strong><?= $b['judul']; ?></strong><br>
            Penulis: <?= $b['penulis']; ?><br>
            Tanggal: <?= $b['tanggal']; ?><br>
            <a href="/berita/detail/<?= $b['id']; ?>">Detail</a>
        </li>
        <hr>
    <?php endforeach; ?>
</ul>

</body>
</html>
