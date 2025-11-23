<?php
    $page_title = "Blog & Berita";
    // Array statis untuk menampung data artikel
    $articles = [
        [
            'title' => 'Keutamaan Menghafal Al-Qur\'an Bagi Santri',
            'date' => '23 November 2025',
            'summary' => 'Pelajari bagaimana menghafal Al-Qur\'an membentuk karakter dan masa depan santri di Pondok Holy Furqon.',
            'link' => 'post-1-keutamaan-tahfidz.php'
        ],
        [
            'title' => 'Galeri Kegiatan Ramadhan di Pondok',
            'date' => '10 Maret 2025',
            'summary' => 'Liputan eksklusif mengenai serangkaian kegiatan spiritual dan sosial selama bulan suci Ramadhan.',
            'link' => 'post-2-kegiatan-ramadhan.php'
        ],
        // Anda bisa menambahkan artikel baru di sini
    ];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - PONDOK HOLY FURQON</title>
    <link rel="stylesheet" href="../style.css"> 
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <main class="content-section">
        <h2><?php echo $page_title; ?> Terbaru</h2>
        <div class="blog-list">
            <?php foreach ($articles as $article): ?>
            <div class="blog-post-summary">
                <h3><?php echo $article['title']; ?></h3>
                <p class="post-date">Dipublikasikan: <?php echo $article['date']; ?></p>
                <p><?php echo $article['summary']; ?></p>
                <a href="<?php echo $article['link']; ?>" class="btn-read-more">Baca Selengkapnya</a>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>