<?php
require_once "koneksi.php";

if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password_input = $_POST["password"] ?? "";

    if ($username === "" || $password_input === "") {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id_user, nama, username, password, role FROM user WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);
        $valid = false;

        if ($data) {
            $stored = (string)$data["password"];
            if (strlen($stored) === 32 && ctype_xdigit($stored)) {
                $valid = hash_equals(strtolower($stored), md5($password_input));
                if ($valid) {
                    $hash = password_hash($password_input, PASSWORD_DEFAULT);
                    $up = mysqli_prepare($conn, "UPDATE user SET password = ? WHERE id_user = ?");
                    mysqli_stmt_bind_param($up, "ss", $hash, $data["id_user"]);
                    mysqli_stmt_execute($up);
                    mysqli_stmt_close($up);
                }
            } else {
                $valid = password_verify($password_input, $stored);
            }
        }

        if ($valid) {
            session_regenerate_id(true);
            $_SESSION["id_user"] = $data["id_user"];
            $_SESSION["nama"] = $data["nama"];
            $_SESSION["username"] = $data["username"];
            $_SESSION["role"] = $data["role"];
            mysqli_stmt_close($stmt);
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Kecamatan Kramatmulya</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
<main class="login-container">
    <header class="login-header">
		<img src = "logo.jpg" class="iconLogo" >
        <p class="government">PEMERINTAH KABUPATEN KUNINGAN</p>
        <h1>KECAMATAN KRAMATMULYA</h1>
        <div class="gold-line"></div>
        <h2>SISTEM INFORMASI<br>ADMINISTRASI SURAT</h2>
        <p class="subtitle">Silakan masuk menggunakan akun terdaftar</p>
    </header>
    <?php if ($error !== ""): ?>
        <div class="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>
    <form method="post" action="login.php">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autofocus autocomplete="username"
                   value="<?php echo htmlspecialchars($_POST["username"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-wrap">
                <input type="password" id="password" name="password" required autocomplete="current-password">
                <button type="button" class="show-password" onclick="togglePassword()">Lihat</button>
            </div>
        </div>
        <button type="submit" class="login-button">MASUK</button>
    </form>
    <footer class="login-footer">&copy; 2026 Kecamatan Kramatmulya</footer>
</main>
<script>
function togglePassword() {
    const p = document.getElementById("password");
    const b = document.querySelector(".show-password");
    p.type = p.type === "password" ? "text" : "password";
    b.textContent = p.type === "password" ? "Lihat" : "Sembunyikan";
}
</script>
</body>
</html>