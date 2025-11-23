<?php
    // Variabel konfigurasi dasar
    $company_name = "PONDOK HOLY FURQON";
    $tagline = "Mencetak Generasi Unggul Berakhlak Mulia";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $company_name; ?> - <?php echo $tagline; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main>
        <section id="hero" class="jumbotron">
            <h1>Selamat Datang di <?php echo $company_name; ?></h1>
            <p class="tagline"><?php echo $tagline; ?></p>
            <a href="#about" class="btn">Pelajari Lebih Lanjut</a>
            <a href="#services" class="btn">Layanan</a>
        </section>

        <?php include 'sections/about.php'; ?>
        <?php include 'sections/services.php'; ?>
        <?php include 'sections/contact.php'; ?>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <a href="https://wa.me/6282135221165" class="floating-whatsapp" target="_blank">
        <img src="images/whatsapp.png" alt="WhatsApp Pondok Holy Furqon">
    </a>
    </body>
</html>

</body>
</html>