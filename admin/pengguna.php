<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
include '../koneksi.php';
$users = mysqli_query($koneksi, "SELECT * FROM users WHERE role='user'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2>Daftar Pengguna</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Aksi</th>
            </tr>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($users)) {
                echo "
                <tr>
                    <td>$no</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['username']}</td>
                    <td><a href='hapus_user.php?id={$row['id']}'>Hapus</a></td>
                </tr>";
                $no++;
            }
            ?>
        </table>
    </div>
</body>
</html>
