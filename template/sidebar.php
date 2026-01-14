<?php
$page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar d-flex flex-column flex-shrink-0 p-3" id="sidebar" style="width: 260px; height: 100vh; position: sticky; top: 0; transition: all 0.3s ease;">
    <ul class="list-unstyled flex-grow-1 mt-3">
        <li class="mb-2">
            <a href="index.php" class="<?= ($page=='index.php')?'active':'' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="mb-2">
            <a href="simulasi.php" class="<?= ($page=='simulasi.php')?'active':'' ?>">
                <i class="bi bi-cpu me-2"></i> Simulasi
            </a>
        </li>
        <li class="mb-2">
            <a href="riwayat.php" class="<?= ($page=='riwayat.php')?'active':'' ?>">
                <i class="bi bi-database me-2"></i> Data History
            </a>
        </li>
        <li class="mb-2">
            <a href="panduan.php" class="<?= ($page=='panduan.php')?'active':'' ?>">
                <i class="bi bi-book me-2"></i> Documentation
            </a>
        </li>
        <li class="mb-2">
            <a href="rules.php" class="<?= ($page=='rules.php')?'active':'' ?>">
                <i class="bi bi-diagram-3 me-2"></i> Basis Aturan
            </a>
        </li>
    </ul>
    <div class="mt-auto pt-3 border-top border-secondary border-opacity-25">
        <small class="text-white-50 d-block mb-1">
            <i class="bi bi-shield-check me-1"></i> Secure & Optimized
        </small>
        <small class="text-white-50">v2.0.1 - Fuzzy Logic</small>
    </div>
</div>
<div class="content flex-grow-1" id="mainContent">