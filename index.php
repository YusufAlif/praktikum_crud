<?php
// 1. KONEKSI DATABASE
$conn = mysqli_connect("localhost", "root", "", "praktikum_crud");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2. CREATE (INSERT DATA) - menggunakan POST
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm  = mysqli_real_escape_string($conn, $_POST['npm']);
    mysqli_query($conn, "INSERT INTO mahasiswa (nama, npm) VALUES ('$nama', '$npm')");
}

// 3. DELETE - menggunakan GET
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$id");
}

// 4. AMBIL DATA UNTUK EDIT (GET)
$edit = false;
if (isset($_GET['edit'])) {
    $edit   = true;
    $id     = (int) $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
    $row    = mysqli_fetch_assoc($result);
}

// 5. UPDATE DATA (POST)
if (isset($_POST['update'])) {
    $id   = (int) $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm  = mysqli_real_escape_string($conn, $_POST['npm']);
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', npm='$npm' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Sederhana - Pertemuan 11</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 650px;
            margin: 40px auto;
            padding: 0 20px;
            background: #f5f5f5;
        }
        h2 {
            border-bottom: 2px solid #333;
            padding-bottom: 8px;
        }
        form input[type="text"] {
            padding: 6px 10px;
            margin-right: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 180px;
        }
        form button {
            padding: 6px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: #fff;
        }
        .btn-tambah  { background: #2563eb; }
        .btn-update  { background: #16a34a; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px 14px;
            text-align: left;
        }
        th { background: #f0f0f0; }
        a.edit-link  { color: #2563eb; margin-right: 8px; text-decoration: none; }
        a.hapus-link { color: #dc2626; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .form-edit { background: #fffbe6; border: 1px solid #facc15; border-radius: 6px; padding: 14px 18px; margin-bottom: 16px; }
        .form-tambah { background: #fff; border: 1px solid #ddd; border-radius: 6px; padding: 14px 18px; margin-bottom: 16px; }
        label { display: inline-block; width: 50px; font-weight: bold; }
    </style>
</head>
<body>

<h2>CRUD Sederhana</h2>

<!-- FORM TAMBAH / EDIT -->
<div class="<?= $edit ? 'form-edit' : 'form-tambah' ?>">
    <form method="POST">
        <input type="hidden" name="id" value="<?= $edit ? $row['id'] : '' ?>">

        <div style="margin-bottom:8px;">
            <label>Nama</label>
            <input type="text" name="nama" placeholder="Masukkan nama"
                   value="<?= $edit ? htmlspecialchars($row['nama']) : '' ?>" required>
        </div>
        <div style="margin-bottom:10px;">
            <label>NPM</label>
            <input type="text" name="npm" placeholder="Masukkan NPM"
                   value="<?= $edit ? htmlspecialchars($row['npm']) : '' ?>" required>
        </div>

        <?php if ($edit): ?>
            <button type="submit" name="update" class="btn-update">&#9998; Update</button>
            <a href="index.php" style="margin-left:10px; color:#555;">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah" class="btn-tambah">+ Tambah</button>
        <?php endif; ?>
    </form>
</div>

<!-- READ (MENAMPILKAN DATA) -->
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NPM</th>
        <th>Aksi</th>
    </tr>
    <?php
    $data = mysqli_query($conn, "SELECT * FROM mahasiswa");
    $no   = 1;
    while ($d = mysqli_fetch_assoc($data)):
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($d['nama']) ?></td>
        <td><?= htmlspecialchars($d['npm'])  ?></td>
        <td>
            <!-- GET untuk edit & delete -->
            <a class="edit-link"  href="?edit=<?= $d['id'] ?>">&#9998; Edit</a>
            <a class="hapus-link" href="?hapus=<?= $d['id'] ?>"
               onclick="return confirm('Yakin hapus data ini?')">&#128465; Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
