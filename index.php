<?php


session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

/**
 * index.php
 * Profil pribadi Muslimin
 */

$profile = [
    'name' => 'Muslimin',
    'tagline' => 'Pribadi yang ingin belajar dan berbagi',
    'photo' => 'assets/fotoku.jpg',
    'about' => 'Saya Muslimin, seorang yang memiliki ketertarikan pada teknologi, pendidikan, dan kewirausahaan. 
                Selalu ingin berkembang dan bermanfaat bagi orang lain.',
    'skills' => ['Pemrograman PHP & Web', 'Networking', 'Desain Sistem', 'Manajemen Proyek'],
    'contact' => [
        'phone' => '+62-821-3410-8500',
        'email' => 'masmus8500@gmail.com',
        'address' => 'Jawa Tengah, Indonesia',
    ],
    'social' => [
        'facebook' => 'https://www.facebook.com/sheren.em.9',
        'instagram' => 'https://www.instagram.com/__dhenbagus?igsh=MWZ1enJmZWNmNmI3Nw==',
        'whatsapp' => 'https://wa.me/6282134108500',
        'github' => 'https://github.com/masmus8500-dot',
        'linkedin' => 'https://www.linkedin.com/in/mas-mus-644b19385/',
    ]
];

function e($s)
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">


<head>
    <meta charset="utf-8">
    <title><?php echo e($profile['name']); ?> - Profil</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="assets/fotoku.jpg">
    <link rel="apple-touch-icon" href="assets/fotoku.jpg">
</head>

<body>
    <div class="container">
        <header>
            <img src="<?php echo e($profile['photo']); ?>" alt="Foto <?php echo e($profile['name']); ?>"
                onerror="this.style.display='none'">
            <div>
                <h1><?php echo e($profile['name']); ?></h1>
                <p><?php echo e($profile['tagline']); ?></p>
            </div>
        </header>

        <section>
            <h2>Tentang Saya</h2>
            <p><?php echo e($profile['about']); ?></p>
        </section>

        <section>
            <h2>Kemampuan</h2>
            <ul>
                <?php foreach ($profile['skills'] as $skill): ?>
                    <li><?php echo e($skill); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="contact">
            <h2>Kontak</h2>
            <p>Telepon: <?php echo e($profile['contact']['phone']); ?></p>
            <p>Email: <a href="mailto:<?php echo e($profile['contact']['email']); ?>"><?php echo e($profile['contact']['email']); ?></a></p>
            <p>Alamat: <?php echo e($profile['contact']['address']); ?></p>
        </section>

        <section class="social">
            <h2>Sosial Media</h2>
            <a href="<?php echo e($profile['social']['facebook']); ?>" target="_blank">
                <img src="assets/icons/facebook.png" alt="Facebook">
            </a>
            <a href="<?php echo e($profile['social']['instagram']); ?>" target="_blank">
                <img src="assets/icons/logoig.jpg" alt="Instagram">
            </a>
            <a href="<?php echo e($profile['social']['github']); ?>" target="_blank">
                <img src="assets/icons/logogit.jpg" alt="GitHub">
            </a>
            <a href="<?php echo e($profile['social']['linkedin']); ?>" target="_blank">
                <img src="assets/icons/logolink.png" alt="LinkedIn">
            </a>
            <?php if (isset($profile['social']['whatsapp'])): ?>
                <a href="<?php echo e($profile['social']['whatsapp']); ?>" target="_blank">
                    <img src="assets/icons/whatsapp.png" alt="WhatsApp">
                </a>
            <?php endif; ?>
        </section>

        <footer>
            &copy; <?php echo date('Y'); ?> <?php echo e($profile['name']); ?>. Semua hak dilindungi.
            <p><a href="logout.php" style="display:inline-block;margin-top:1rem;color:red;">Logout</a></p>
        </footer>
    </div>
</body>

</html>