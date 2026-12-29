<?php
session_start();
require_once "koneksi.php";

// Jika pengguna sudah login, arahkan ke halaman admin.
if (isset($_SESSION["username"])) {
    header("Location: admin.php");
    exit;
}

$error = "";
$input_username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    $input_username = trim($_POST["username"] ?? "");
    $input_password = $_POST["password"] ?? "";

    if ($input_username === "" || $input_password === "") {
        $error = "Username dan password harus diisi.";
    } elseif (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
        $error = "Koneksi database gagal. Pastikan MySQL aktif dan database webdailyjournal sudah di-import.";
    } else {
        // Mengikuti materi tutorial: password dibandingkan menggunakan MD5.
        $password_md5 = md5($input_password);

        $stmt = $conn->prepare(
        "SELECT id, `user` AS username, foto
         FROM `user`
         WHERE `user` = ? AND password = ?
         LIMIT 1"
         );

        if ($stmt) {
            $stmt->bind_param("ss", $input_username, $password_md5);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($data = $result->fetch_assoc()) {
                session_regenerate_id(true);
                $_SESSION["id"] = $data["id"];
                $_SESSION["username"] = $data["username"];
                $_SESSION["foto"] = $data["foto"] ?? "";

                $stmt->close();
                header("Location: admin.php");
                exit;
            }

            $error = "Username atau password salah.";
            $stmt->close();
        } else {
            $error = "Query login gagal: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Porsche Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f8d7da, #f8f9fa 55%, #dee2e6);
        }
        .login-card {
            width: 100%;
            max-width: 430px;
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(0,0,0,.12);
        }
        .login-header {
            padding: 28px 24px;
            color: #fff;
            text-align: center;
            background: #212529;
        }
        .login-header i { font-size: 2.2rem; }
        .login-body { padding: 30px; }
        .form-control { padding: 12px 14px; }
        .btn-login { padding: 12px; font-weight: 600; }
    </style>
</head>
<body>
<main class="card login-card">
    <header class="login-header">
        <i class="bi bi-car-front-fill"></i>
        <h1 class="h3 fw-bold mt-2 mb-1">Porsche Daily Journal</h1>
        <p class="mb-0 text-white-50">Silakan masuk ke akun Anda</p>
    </header>

    <div class="login-body">
        <?php if ($error !== ""): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="username" name="username"
                           placeholder="Masukkan username"
                           value="<?= htmlspecialchars($input_username, ENT_QUOTES, "UTF-8") ?>" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Masukkan password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Tampilkan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-dark btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="index 1.html" class="text-decoration-none text-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke halaman utama
            </a>
        </div>
    </div>
</main>
<script>
const togglePassword = document.getElementById("togglePassword");
const passwordInput = document.getElementById("password");
togglePassword.addEventListener("click", function () {
    const show = passwordInput.type === "password";
    passwordInput.type = show ? "text" : "password";
    this.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
});
</script>
</body>
</html>
