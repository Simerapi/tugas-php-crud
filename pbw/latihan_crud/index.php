<?php
// ======================================================
// APLIKASI CRUD ARTICLE - LATIHAN CRUD DATA
// Jalankan menggunakan XAMPP (Apache + MySQL)
// ======================================================

// 1. KONEKSI KE MYSQL DAN PERSIAPAN DATABASE
$host = "localhost";
$user = "root";
$password = "";
$database = "webdailyjournal";

$koneksi = mysqli_connect($host, $user, $password);

if (!$koneksi) {
    die("Koneksi ke MySQL gagal: " . mysqli_connect_error());
}

// Buat database jika belum tersedia
if (!mysqli_query($koneksi, "CREATE DATABASE IF NOT EXISTS `$database`")) {
    die("Gagal membuat database: " . mysqli_error($koneksi));
}

mysqli_select_db($koneksi, $database);
mysqli_set_charset($koneksi, "utf8mb4");

// Buat tabel sesuai struktur pada modul PDF
$sqlTabel = "CREATE TABLE IF NOT EXISTS article (
    id INT(11) NOT NULL AUTO_INCREMENT,
    judul TEXT DEFAULT NULL,
    isi TEXT DEFAULT NULL,
    gambar TEXT DEFAULT NULL,
    tanggal DATETIME DEFAULT NULL,
    username VARCHAR(50) DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!mysqli_query($koneksi, $sqlTabel)) {
    die("Gagal membuat tabel article: " . mysqli_error($koneksi));
}

// 2. PROSES HAPUS DATA
// PROSES HAPUS DATA
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $query = mysqli_prepare(
        $koneksi,
        "DELETE FROM article WHERE id = ?"
    );

    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);

    header("Location: index.php");
    exit;
}

// 3. PROSES UPDATE DATA
// PROSES UPDATE DATA
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $tanggal = date('Y-m-d H:i:s');

    $query = mysqli_prepare(
        $koneksi,
        "UPDATE article
         SET judul = ?, isi = ?, tanggal = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $query,
        "sssi",
        $judul,
        $isi,
        $tanggal,
        $id
    );

    mysqli_stmt_execute($query);

    header("Location: index.php");
    exit;
}

// 4. PROSES TAMBAH DATA
if (isset($_POST['simpan'])) {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $tanggal = date('Y-m-d H:i:s');

    if ($judul === '' || $isi === '') {
        header("Location: index.php?error=kosong");
        exit;
    }

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO article (judul, isi, tanggal) VALUES (?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "sss", $judul, $isi, $tanggal);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php?pesan=simpan");
    exit;
}

// 5. AMBIL DATA UNTUK EDIT
$edit = null;

if (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM article WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $idEdit);
    mysqli_stmt_execute($stmt);
    $hasilEdit = mysqli_stmt_get_result($stmt);
    $edit = mysqli_fetch_assoc($hasilEdit);
    mysqli_stmt_close($stmt);

    if (!$edit) {
        header("Location: index.php?error=tidakditemukan");
        exit;
    }
}

// 6. AMBIL SELURUH DATA ARTIKEL
$query = mysqli_query($koneksi, "SELECT * FROM article ORDER BY id DESC");

function e($nilai) {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Data Article</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px 16px;
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #253047;
        }
        .container {
            max-width: 1050px;
            margin: auto;
        }
        h1 { margin: 0 0 8px; color: #172554; }
        .subtitle { color: #64748b; margin: 0 0 24px; }
        .panel {
            background: #fff;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .06);
        }
        h2 { margin: 0 0 18px; font-size: 20px; }
        label { display: block; font-weight: bold; margin: 12px 0 7px; }
        input[type="text"], textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font: inherit;
        }
        textarea { resize: vertical; min-height: 120px; }
        input:focus, textarea:focus {
            outline: 2px solid #bfdbfe;
            border-color: #3b82f6;
        }
        button, .btn {
            display: inline-block;
            border: 0;
            border-radius: 7px;
            padding: 10px 15px;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }
        .primary { background: #2563eb; color: white; }
        .secondary { background: #64748b; color: white; }
        .edit { color: #1d4ed8; font-weight: bold; }
        .delete { color: #dc2626; font-weight: bold; }
        .actions { white-space: nowrap; }
        .message {
            padding: 12px 14px;
            border-radius: 7px;
            margin-bottom: 18px;
            background: #dcfce7;
            color: #166534;
        }
        .error { background: #fee2e2; color: #991b1b; }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: top;
        }
        th { background: #eff6ff; color: #1e3a8a; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .content-cell { max-width: 360px; white-space: pre-wrap; overflow-wrap: anywhere; }
        .empty { text-align: center; color: #64748b; }
        @media (max-width: 600px) {
            body { padding: 18px 10px; }
            .panel { padding: 16px; }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>CRUD Data Article</h1>
    <p class="subtitle">Aplikasi sederhana untuk menambah, melihat, mengedit, dan menghapus artikel.</p>

    <?php if (isset($_GET['pesan'])): ?>
        <div class="message">
            <?php
            $pesan = [
                'simpan' => 'Artikel berhasil ditambahkan.',
                'update' => 'Artikel berhasil diperbarui.',
                'hapus'  => 'Artikel berhasil dihapus.'
            ];
            echo e($pesan[$_GET['pesan']] ?? 'Proses berhasil.');
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="message error">
            <?php
            $error = [
                'kosong' => 'Judul dan isi artikel wajib diisi.',
                'tidakditemukan' => 'Data artikel tidak ditemukan.'
            ];
            echo e($error[$_GET['error']] ?? 'Terjadi kesalahan.');
            ?>
        </div>
    <?php endif; ?>

    <section class="panel">
        <h2><?= $edit ? 'Edit Artikel' : 'Tambah Artikel'; ?></h2>

        <form method="POST" action="index.php">
            <?php if ($edit): ?>
                <input type="hidden" name="id" value="<?= e($edit['id']); ?>">
            <?php endif; ?>

            <label for="judul">Judul Artikel</label>
            <input
                type="text"
                id="judul"
                name="judul"
                value="<?= e($edit['judul'] ?? ''); ?>"
                placeholder="Masukkan judul artikel"
                required
            >

            <label for="isi">Isi Artikel</label>
            <textarea
                id="isi"
                name="isi"
                placeholder="Tulis isi artikel di sini..."
                required
            ><?= e($edit['isi'] ?? ''); ?></textarea>

            <br><br>
            <?php if ($edit): ?>
                <button class="primary" type="submit" name="update">Update Artikel</button>
                <a class="btn secondary" href="index.php">Batal</a>
            <?php else: ?>
                <button class="primary" type="submit" name="simpan">Simpan Artikel</button>
            <?php endif; ?>
        </form>
    </section>

    <section class="panel">
        <h2>Daftar Artikel</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Isi</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($data = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= e($data['judul']); ?></td>
                            <td class="content-cell"><?= e($data['isi']); ?></td>
                            <td><?= e($data['tanggal']); ?></td>
                            <td class="actions">
                                <a class="edit" href="index.php?edit=<?= (int) $data['id']; ?>">Edit</a>
                                |
                                <a
                                    class="delete"
                                    href="index.php?hapus=<?= (int) $data['id']; ?>"
                                    onclick="return confirm('Yakin ingin menghapus artikel ini?')"
                                >Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty">Belum ada artikel. Silakan tambahkan artikel melalui form di atas.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
</body>
</html>
<?php
mysqli_close($koneksi);
?>
