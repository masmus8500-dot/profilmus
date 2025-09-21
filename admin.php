<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Dashboard Admin</title>
</head>

<body>
    <h1>Dashboard Admin</h1>
    <ul>
        <li><a href="edit_profile.php">Edit Profil Utama</a></li>
        <li><a href="manage_skills.php">Kelola Skills</a></li>
        <li><a href="manage_contacts.php">Kelola Kontak</a></li>
        <li><a href="manage_socials.php">Kelola Sosial Media</a></li>
    </ul>
    <a href="index.php">Lihat Profil</a> | <a href="logout.php">Logout</a>
</body>

</html>