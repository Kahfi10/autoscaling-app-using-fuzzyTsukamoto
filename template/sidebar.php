<?php
$page = basename($_SERVER['PHP_SELF']); // Cek halaman apa yang sedang dibuka
?>
<div class="sidebar d-flex flex-column flex-shrink-0 p-3" style="width: 250px;">
    <h4 class="text-center mb-4">☁️ Server AI</h4>
    <ul class="list-unstyled">
        <li>
            <a href="index.php" class="<?= ($page=='index.php')?'active':'' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="simulasi.php" class="<?= ($page=='simulasi.php')?'active':'' ?>">
                <i class="bi bi-cpu me-2"></i> Simulasi Baru
            </a>
        </li>
        <li>
            <a href="riwayat.php" class="<?= ($page=='riwayat.php')?'active':'' ?>">
                <i class="bi bi-table me-2"></i> Riwayat Data
            </a>
        </li>
        <li>
            <a href="panduan.php" class="<?= ($page=='panduan.php')?'active':'' ?>">
                <i class="bi bi-book me-2"></i> Panduan
            </a>
        </li>
    </ul>
</div>
<!-- Buka konten di sini (ditutup di footer) -->
<div class="content flex-grow-1 p-4">