<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

// Check if user is logged in
requireLogin();

// Get current user
$currentUser = getCurrentUser();
$role = $_SESSION['role'];

$pageTitle = "Profil Saya";
include 'includes/header.php';
?>

<div class="profile-container">
    <div class="profile-header">
        <div class="profile-avatar">
            <?php echo strtoupper(substr($currentUser['username'], 0, 1)); ?>
        </div>
        <div class="profile-info">
            <h2><?php echo $currentUser['guru_nama'] ?? $currentUser['siswa_nama']; ?></h2>
            <p><?php echo ucfirst($currentUser['role']); ?></p>
        </div>
    </div>

    <div class="profile-details">
        <h3>Informasi Akun</h3>
        <div class="detail-row">
            <div class="detail-label">Username:</div>
            <div class="detail-value"><?php echo $currentUser['username']; ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Role:</div>
            <div class="detail-value"><?php echo ucfirst($currentUser['role']); ?></div>
        </div>

        <?php if ($role === 'guru'): ?>
            <h3>Informasi Guru</h3>
            <div class="detail-row">
                <div class="detail-label">Nama:</div>
                <div class="detail-value"><?php echo $currentUser['guru_nama']; ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Mata Pelajaran:</div>
                <div class="detail-value"><?php echo $currentUser['mapel']; ?></div>
            </div>
        <?php else: ?>
            <h3>Informasi Siswa</h3>
            <div class="detail-row">
                <div class="detail-label">Nama:</div>
                <div class="detail-value"><?php echo $currentUser['siswa_nama']; ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Kelas:</div>
                <div class="detail-value"><?php echo $currentUser['kelas']; ?></div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>