<?php
require_once "koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

/*
 * Konfigurasi nama tabel dan kolom mengikuti screenshot struktur phpMyAdmin.
 * Nama tabel diasumsikan: surat_masuk, surat_keluar, disposisi_surat, kelola_surat.
 */
$configs = [
    "suratmasuk" => [
        "title" => "Surat Masuk", "table" => "suratmasuk", "pk" => "id_surat_masuk", "prefix" => "SM",
        "fields" => [
            "nomor_surat" => ["label" => "Nomor Surat", "type" => "text"],
            "tanggal_surat" => ["label" => "Tanggal Surat", "type" => "date"],
            "tanggal_diterima" => ["label" => "Tanggal Diterima", "type" => "date"],
            "perihal" => ["label" => "Perihal", "type" => "textarea"]
        ]
    ],
    "suratkeluar" => [
        "title" => "Surat Keluar", "table" => "suratkeluar", "pk" => "id_surat_keluar", "prefix" => "SK",
        "fields" => [
            "nomor_surat" => ["label" => "Nomor Surat", "type" => "text"],
            "tanggal_surat" => ["label" => "Tanggal Surat", "type" => "date"],
            "tanggal_dikirim" => ["label" => "Tanggal Dikirim", "type" => "date"],
            "perihal" => ["label" => "Perihal", "type" => "textarea"]
        ]
    ],
    "disposisisurat" => [
        "title" => "Disposisi Surat", "table" => "disposisisurat", "pk" => "id_disposisi", "prefix" => "DP",
        "fields" => [
            "id_surat_masuk" => ["label" => "Surat Masuk", "type" => "surat_masuk_select"],
            "tanggal_disposisi" => ["label" => "Tanggal Disposisi", "type" => "date"],
            "tujuan_disposisi" => ["label" => "Tujuan Disposisi", "type" => "text"],
            "isi_disposisi" => ["label" => "Isi Disposisi", "type" => "textarea"]
        ]
    ],
    "kelolasurat" => [
        "title" => "Kelola Surat", "table" => "kelolasurat", "pk" => "id_surat", "prefix" => "KS",
        "fields" => [
            "jenis_surat" => ["label" => "Jenis Surat", "type" => "text"],
            "tanggal_surat" => ["label" => "Tanggal Surat", "type" => "date"],
            "keterangan" => ["label" => "Keterangan", "type" => "textarea"]
        ]
    ]
];

$module = $module ?? "";
if (!isset($configs[$module])) {
    die("Modul tidak ditemukan.");
}
$config = $configs[$module];
$table = $config["table"];
$pk = $config["pk"];
$fields = $config["fields"];
$message = "";
$error = "";

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function bind_values($stmt, $values) {
    if (!$values) return;
    $types = str_repeat("s", count($values));
    $refs = [];
    foreach ($values as $key => &$value) {
        $refs[$key] = &$value;
    }
    array_unshift($refs, $types);
    call_user_func_array([$stmt, "bind_param"], $refs);
}

function make_id($prefix) {
    return $prefix . strtoupper(bin2hex(random_bytes(5)));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $posted_id = trim($_POST["record_id"] ?? "");

    if ($action === "delete" && $posted_id !== "") {
        $stmt = mysqli_prepare($conn, "DELETE FROM `$table` WHERE `$pk` = ?");
        mysqli_stmt_bind_param($stmt, "s", $posted_id);
        if (mysqli_stmt_execute($stmt)) $message = "Data berhasil dihapus.";
        else $error = "Data gagal dihapus: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    } elseif ($action === "save") {
        $values = [];
        foreach ($fields as $column => $meta) {
            $values[$column] = trim($_POST[$column] ?? "");
        }

        // Pastikan pilihan surat masuk pada disposisi benar-benar tersedia.
        if ($module === "disposisi_surat") {
            $check = mysqli_prepare($conn, "SELECT `$pk` FROM `suratmasuk` WHERE `id_surat_masuk` = ?");
            mysqli_stmt_bind_param($check, "s", $values["id_surat_masuk"]);
            mysqli_stmt_execute($check);
            $found = mysqli_stmt_get_result($check)->num_rows > 0;
            mysqli_stmt_close($check);
            if (!$found) $error = "Pilih data surat masuk yang tersedia terlebih dahulu.";
        }

        if ($error === "") {
            foreach ($values as $column => $value) {
                if ($value === "") {
                    $error = "Semua kolom wajib diisi.";
                    break;
                }
            }
        }

        if ($error === "") {
            if ($posted_id !== "") {
                $sets = [];
                foreach (array_keys($values) as $column) $sets[] = "`$column` = ?";
                $sql = "UPDATE `$table` SET " . implode(", ", $sets) . " WHERE `$pk` = ?";
                $stmt = mysqli_prepare($conn, $sql);
                $params = array_values($values);
                $params[] = $posted_id;
                bind_values($stmt, $params);
                if (mysqli_stmt_execute($stmt)) $message = "Data berhasil diperbarui.";
                else $error = "Data gagal diperbarui: " . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            } else {
                $new_id = make_id($config["prefix"]);
                $columns = array_merge([$pk], array_keys($values));
                $placeholders = implode(", ", array_fill(0, count($columns), "?"));
                $sql = "INSERT INTO `$table` (`" . implode("`, `", $columns) . "`) VALUES ($placeholders)";
                $stmt = mysqli_prepare($conn, $sql);
                $params = array_merge([$new_id], array_values($values));
                bind_values($stmt, $params);
                if (mysqli_stmt_execute($stmt)) $message = "Data berhasil disimpan. ID: " . $new_id;
                else $error = "Data gagal disimpan: " . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }
}

$edit_data = null;
$edit_id = trim($_GET["edit"] ?? "");
if ($edit_id !== "") {
    $stmt = mysqli_prepare($conn, "SELECT * FROM `$table` WHERE `$pk` = ?");
    mysqli_stmt_bind_param($stmt, "s", $edit_id);
    mysqli_stmt_execute($stmt);
    $edit_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

$select_columns = array_merge([$pk], array_keys($fields));
$sql = "SELECT `" . implode("`, `", $select_columns) . "` FROM `$table` ORDER BY `$pk` DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Tidak dapat membaca tabel `$table`. Pastikan nama tabel di database sesuai. Detail: " . h(mysqli_error($conn)));
}

$surat_options = [];
if ($module === "disposisisurat") {
    $opt_result = mysqli_query($conn, "SELECT id_surat_masuk, nomor_surat, perihal FROM suratmasuk ORDER BY tanggal_surat DESC");
    if ($opt_result) while ($opt = mysqli_fetch_assoc($opt_result)) $surat_options[] = $opt;
}
$role_safe = h($_SESSION["role"] ?? "");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo h($config["title"]); ?> - Kecamatan Kramatmulya</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
<aside class="sidebar">
    <div class="sidebar-brand"><img src = "logo.jpg" class="iconSmall" ><div><strong>KECAMATAN</strong><span>KRAMATMULYA</span></div></div>
    <p class="menu-caption">MENU UTAMA</p>
    <a href="dashboard.php">Beranda</a>
    <a class="<?php echo $module === "suratmasuk" ? "active" : ""; ?>" href="surat_masuk.php">Surat Masuk</a>
    <a class="<?php echo $module === "suratkeluar" ? "active" : ""; ?>" href="surat_keluar.php">Surat Keluar</a>
    <a class="<?php echo $module === "disposisisurat" ? "active" : ""; ?>" href="disposisi_surat.php">Disposisi Surat</a>
    <a class="<?php echo $module === "kelolasurat" ? "active" : ""; ?>" href="kelola_surat.php">Kelola Surat</a>
    <a class="logout-link" href="logout.php">Keluar</a>
</aside>

<main class="dashboard-main">
    <header class="topbar">
        <div><p class="eyebrow">SISTEM INFORMASI ADMINISTRASI SURAT</p><h1><?php echo h($config["title"]); ?></h1></div>
        <div class="user-chip"><span class="user-avatar">U</span><span><strong><?php echo h($_SESSION["nama"] ?? "Pengguna"); ?></strong><small><?php echo $role_safe; ?></small></span></div>
    </header>

    <?php if ($message): ?><div class="success-message"><?php echo h($message); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert"><?php echo h($error); ?></div><?php endif; ?>

    <section class="crud-panel">
        <h2><?php echo $edit_data ? "Edit " : "Tambah "; ?><?php echo h($config["title"]); ?></h2>
        <form method="post" class="crud-form">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="record_id" value="<?php echo h($edit_data[$pk] ?? ""); ?>">
            <div class="crud-fields">
            <?php foreach ($fields as $column => $meta): ?>
                <div class="form-group">
                    <label for="<?php echo h($column); ?>"><?php echo h($meta["label"]); ?></label>
                    <?php if ($meta["type"] === "textarea"): ?>
                        <textarea id="<?php echo h($column); ?>" name="<?php echo h($column); ?>" rows="3" required><?php echo h($edit_data[$column] ?? ""); ?></textarea>
                    <?php elseif ($meta["type"] === "surat_masuk_select"): ?>
                        <select id="<?php echo h($column); ?>" name="<?php echo h($column); ?>" required>
                            <option value="">-- Pilih Surat Masuk --</option>
                            <?php foreach ($surat_options as $opt): ?>
                                <option value="<?php echo h($opt["id_surat_masuk"]); ?>" <?php echo (($edit_data[$column] ?? "") === $opt["id_surat_masuk"]) ? "selected" : ""; ?>>
                                    <?php echo h($opt["nomor_surat"] . " - " . $opt["perihal"]); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input type="<?php echo h($meta["type"]); ?>" id="<?php echo h($column); ?>" name="<?php echo h($column); ?>" value="<?php echo h($edit_data[$column] ?? ""); ?>" required>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            </div>
            <div class="form-actions">
                <button type="submit" class="primary-button"><?php echo $edit_data ? "Simpan Perubahan" : "Simpan Data"; ?></button>
                <?php if ($edit_data): ?><a class="secondary-button" href="<?php echo h($module); ?>.php">Batal</a><?php endif; ?>
                <a class="secondary-button" href="dashboard.php">Kembali ke Dashboard</a>
            </div>
        </form>
    </section>

    <section class="crud-panel table-panel">
        <h2>Daftar <?php echo h($config["title"]); ?></h2>
        <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>No.</th><th><?php echo h($pk); ?></th>
            <?php foreach ($fields as $meta): ?><th><?php echo h($meta["label"]); ?></th><?php endforeach; ?>
            <th>Aksi</th></tr></thead>
            <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo h($row[$pk]); ?></td>
                    <?php foreach ($fields as $column => $meta): ?>
                        <td><?php echo h($row[$column]); ?></td>
                    <?php endforeach; ?>
                    <td class="action-cell">
                        <a class="edit-button" href="?edit=<?php echo urlencode($row[$pk]); ?>">Edit</a>
                        <form method="post" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="record_id" value="<?php echo h($row[$pk]); ?>">
                            <button type="submit" class="delete-button">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="<?php echo count($fields) + 3; ?>" class="empty-row">Belum ada data.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </section>
</main>
</body>
</html>