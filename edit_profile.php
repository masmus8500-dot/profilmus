<?php
session_start();
require "db.php";

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$profile = $conn->query("SELECT * FROM profile WHERE user_id=$user_id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $tagline = $_POST['tagline'];
    $about = $_POST['about'];
    $photo = $_POST['photo'];

    $stmt = $conn->prepare("UPDATE profile SET name=?, tagline=?, about=?, photo=? WHERE user_id=?");
    $stmt->bind_param("ssssi", $name, $tagline, $about, $photo, $user_id);
    $stmt->execute();

    header("Location: admin.php");
    exit;
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit Profil</title>
</head>

<body>
    <h2>Edit Profil Utama</h2>
    <form method="POST">
        Nama: <input type="text" name="name" value="<?= $profile['name'] ?>"><br><br>
        Tagline: <input type="text" name="tagline" value="<?= $profile['tagline'] ?>"><br><br>
        Foto (path): <input type="text" name="photo" value="<?= $profile['photo'] ?>"><br><br>
        About: <br><textarea name="about" rows="5" cols="50"><?= $profile['about'] ?></textarea><br><br>
        <button type="submit">Simpan</button>
    </form>
    <a href="admin.php">Kembali</a>
</body>

</html>