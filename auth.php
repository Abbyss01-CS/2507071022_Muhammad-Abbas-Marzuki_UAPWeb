<?php
require 'koneksi.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'register') {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $email === '' || $password === '') {
            $error = "Semua kolom registrasi wajib diisi.";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter.";
        } else {
            $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE nama = ?");
            mysqli_stmt_bind_param($cek, "s", $nama);
            mysqli_stmt_execute($cek);
            mysqli_stmt_store_result($cek);

            if (mysqli_stmt_num_rows($cek) > 0) {
                $error = "Nama sudah terdaftar, gunakan nama lain.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hash);
                mysqli_stmt_execute($stmt);
                $sukses = "Registrasi berhasil, silakan login.";
            }
        }
    } elseif ($aksi === 'login') {
        $nama = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $password === '') {
            $error = "Nama dan password wajib diisi.";
        } else {
            $stmt = mysqli_prepare($conn, "SELECT id, nama, password FROM users WHERE nama = ?");
            mysqli_stmt_bind_param($stmt, "s", $nama);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $id, $nama_db, $hash_db);

            if (mysqli_stmt_fetch($stmt) && password_verify($password, $hash_db)) {
                $_SESSION['id'] = $id;
                $_SESSION['nama'] = $nama_db;
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Nama atau password salah.";
            }
        }
    }
}

$judul_halaman = "Login & Registrasi";
include 'includes/header.php';
?>

<?php if ($error): ?><p class="alert alert-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if ($sukses): ?><p class="alert alert-ok"><?= htmlspecialchars($sukses) ?></p><?php endif; ?>

<div class="auth-wrap">
    <section class="card">
        <h2>Login Panitia</h2>
        <form action="auth.php" method="POST">
            <fieldset>
                <legend>Form Login</legend>
                <label for="login_nama">Nama</label>
                <input type="text" id="login_nama" name="nama" required>
                <label for="login_password">Password</label>
                <input type="password" id="login_password" name="password" required>
                <input type="hidden" name="aksi" value="login">
            </fieldset>
            <button type="submit" class="btn">Login</button>
        </form>
    </section>

    <section class="card">
        <h2>Registrasi Panitia</h2>
        <form action="auth.php" method="POST">
            <fieldset>
                <legend>Form Registrasi</legend>
                <label for="reg_nama">Nama</label>
                <input type="text" id="reg_nama" name="nama" required>
                <label for="reg_email">Email</label>
                <input type="email" id="reg_email" name="email" required>
                <label for="reg_password">Password (min. 6 karakter)</label>
                <input type="password" id="reg_password" name="password" required>
                <input type="hidden" name="aksi" value="register">
            </fieldset>
            <button type="submit" class="btn">Daftar</button>
        </form>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
