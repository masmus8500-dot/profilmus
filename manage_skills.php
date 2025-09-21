<?php
session_start();
require "db.php";
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$profile = $conn->query("SELECT * FROM profile WHERE user_id=$user_id")->fetch_assoc();
$profile_id = $profile['id'];

// tambah skill
if (isset($_POST['add'])) {
    $skill = $_POST['skill'];
    $stmt = $conn->prepare("INSERT INTO skills (profile_id, skill) VALUES (?, ?)");
    $stmt->bind_param("is", $profile_id, $skill);
    $stmt->execute();
}

// hapus skill
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM skills WHERE id=$id");
}

$skills = $conn->query("SELECT * FROM skills WHERE profile_id=$profile_id");
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Kelola Skills</title>
</head>

<body>
    <h2>Kelola Skills</h2>
    <form method="POST">
        <input type="text" name="skill" placeholder="Skill baru" required>
        <button type="submit" name="add">Tambah</button>
    </form>
    <ul>
        <?php while ($s = $skills->fetch_assoc()): ?>
            <li><?= $s['skill'] ?> <a href="?del=<?= $s['id'] ?>" onclick="return confirm('Hapus?')">[hapus]</a></li>
        <?php endwhile; ?>
    </ul>
    <a href="admin.php">Kembali</a>
</body>

</html>