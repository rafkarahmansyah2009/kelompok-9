<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

// Redirect to dashboard if already logged in
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$success = '';

// Process registration form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    $nama = $_POST['nama'];

    // Validate input
    if (empty($username) || empty($password) || empty($confirm_password) || empty($role) || empty($nama)) {
        $error = "Semua field harus diisi";
    } elseif ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok";
    } else {
        // Check if username already exists
        $check_query = "SELECT id FROM users WHERE username = ?";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "Username sudah digunakan";
        } else {
            // Start transaction
            $conn->begin_transaction();

            try {
                // Insert into users table
                $insert_user_query = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
                $insert_user_stmt = $conn->prepare($insert_user_query);
                $insert_user_stmt->bind_param("sss", $username, $password, $role);
                $insert_user_stmt->execute();
                $user_id = $conn->insert_id;

                // Insert into role-specific table
                if ($role === 'guru') {
                    $mapel = $_POST['mapel'];
                    $insert_role_query = "INSERT INTO guru (user_id, nama, mapel) VALUES (?, ?, ?)";
                    $insert_role_stmt = $conn->prepare($insert_role_query);
                    $insert_role_stmt->bind_param("iss", $user_id, $nama, $mapel);
                    $insert_role_stmt->execute();
                } else {
                    $kelas = $_POST['kelas'];
                    $insert_role_query = "INSERT INTO siswa (user_id, nama, kelas) VALUES (?, ?, ?)";
                    $insert_role_stmt = $conn->prepare($insert_role_query);
                    $insert_role_stmt->bind_param("iss", $user_id, $nama, $kelas);
                    $insert_role_stmt->execute();
                }

                // Commit transaction
                $conn->commit();
                $success = "Registrasi berhasil! Silakan <a href='login.php'>masuk</a> dengan akun Anda.";

                // Close statements
                $insert_user_stmt->close();
                if (isset($insert_role_stmt)) {
                    $insert_role_stmt->close();
                }
            } catch (Exception $e) {
                // Rollback transaction
                $conn->rollback();
                $error = "Terjadi kesalahan: " . $e->getMessage();
            }
        }

        $check_stmt->close();
    }
}

$pageTitle = "Register";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-header">
        <h2>Buat Akun Baru</h2>
        <p>Silakan isi formulir di bawah ini</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="post" id="registerForm">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Konfirmasi Password</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Daftar Sebagai</label>
            <div class="radio-group">
                <div class="radio-option">
                    <input type="radio" id="role_guru" name="role" value="guru" required>
                    <label for="role_guru">Guru</label>
                </div>
                <div class="radio-option">
                    <input type="radio" id="role_siswa" name="role" value="siswa" required>
                    <label for="role_siswa">Siswa</label>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" required>
        </div>

        <div class="form-group" id="mapelGroup" style="display: none;">
            <label for="mapel">Mata Pelajaran</label>
            <input type="text" id="mapel" name="mapel" class="form-control">
        </div>

        <div class="form-group" id="kelasGroup" style="display: none;">
            <label for="kelas">Kelas</label>
            <input type="text" id="kelas" name="kelas" class="form-control">
        </div>

        <button type="submit" class="btn btn-block">Daftar</button>
    </form>

    <div class="auth-footer">
        <p>Sudah punya akun? <a href="login.php">Masuk</a></p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleGuru = document.getElementById('role_guru');
        const roleSiswa = document.getElementById('role_siswa');
        const mapelGroup = document.getElementById('mapelGroup');
        const kelasGroup = document.getElementById('kelasGroup');
        const mapelInput = document.getElementById('mapel');
        const kelasInput = document.getElementById('kelas');

        function toggleRoleFields() {
            if (roleGuru.checked) {
                mapelGroup.style.display = 'block';
                kelasGroup.style.display = 'none';
                mapelInput.required = true;
                kelasInput.required = false;
            } else if (roleSiswa.checked) {
                mapelGroup.style.display = 'none';
                kelasGroup.style.display = 'block';
                mapelInput.required = false;
                kelasInput.required = true;
            } else {
                mapelGroup.style.display = 'none';
                kelasGroup.style.display = 'none';
                mapelInput.required = false;
                kelasInput.required = false;
            }
        }

        roleGuru.addEventListener('change', toggleRoleFields);
        roleSiswa.addEventListener('change', toggleRoleFields);
    });
</script>

<?php include 'includes/footer.php'; ?>