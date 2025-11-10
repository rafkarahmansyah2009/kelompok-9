<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

// Check if user is logged in
requireLogin();

// Get current user
$currentUser = getCurrentUser();
$role = $_SESSION['role'];

// Get data based on role
if ($role === 'guru') {
    $query = "SELECT g.*, u.username FROM guru g JOIN users u ON g.user_id = u.id";
    $tableTitle = "Data Guru";
    $tableHeaders = ["ID", "Username", "Nama", "Mata Pelajaran"];
} else {
    $query = "SELECT s.*, u.username FROM siswa s JOIN users u ON s.user_id = u.id";
    $tableTitle = "Data Siswa";
    $tableHeaders = ["ID", "Username", "Nama", "Kelas"];
}

$result = $conn->query($query);
$data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

$pageTitle = "Dashboard";
include 'includes/header.php';
?>

<div class="dashboard-header">
    <h2><?php echo $tableTitle; ?></h2>
    <div class="user-info">
        <div class="user-avatar">
            <?php echo strtoupper(substr($currentUser['username'], 0, 1)); ?>
        </div>
        <div class="user-details">
            <div class="user-name"><?php echo $currentUser['guru_nama'] ?? $currentUser['siswa_nama']; ?></div>
            <div class="user-role"><?php echo ucfirst($currentUser['role']); ?></div>
        </div>
    </div>
</div>

<?php if (!empty($data)): ?>
    <table class="data-table">
        <thead>
            <tr>
                <?php foreach ($tableHeaders as $header): ?>
                    <th><?php echo $header; ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['mapel'] ?? $row['kelas']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Tidak ada data yang tersedia.</p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>