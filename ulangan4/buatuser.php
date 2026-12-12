<?php
$koneksi = require __DIR__ . '/koneksi.php';

$namauser = 'Amelia User';
$username = 'ameliauser';
$password = 'ameliauser';

$stmt = $koneksi->prepare("SELECT iduser FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<h3>Username sudah terdaftar!</h3>";
    echo "<p>Akun ameliauser tidak dibuat ulang.</p>";
    exit;
}
$stmt->close();

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $koneksi->prepare(
    "INSERT INTO user (namauser, username, password, nohp, alamat, foto) VALUES (?, ?, ?, '', '', '')"
);
$stmt->bind_param("sss", $namauser, $username, $passwordHash);

if ($stmt->execute()) {
    echo "<h2>Berhasil!</h2>";
    echo "<p>Akun pengguna berhasil dibuat.</p>";
    echo "<p>Username: <b>ameliauser</b></p>";
    echo "<p>Password: <b>ameliauser</b></p>";
} else {
    echo "<h3>Gagal membuat akun!</h3>";
    echo "<p>" . htmlspecialchars($stmt->error) . "</p>";
}

$stmt->close();
$koneksi->close();
?>
