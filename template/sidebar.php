<?php
$page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar d-flex flex-column flex-shrink-0 p-3" style="width: 260px; height: 100vh; position: sticky; top: 0;">
    <div class="mb-4 text-center">
        <div class="d-inline-block p-2 bg-white bg-opacity-10 rounded-3 mb-2">
            <i class="bi bi-cloud-arrow-up fs-2 text-white"></i>
        </div>
        <h4 class="mb-0">AutoScale Pro</h4>
        <small class="text-white-50">Intelligent Scaling</small>
    </div>
    <ul class="list-unstyled flex-grow-1">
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
    </ul>
    <div class="mt-auto pt-3 border-top border-secondary border-opacity-25">
        <small class="text-white-50 d-block mb-1">
            <i class="bi bi-shield-check me-1"></i> Secure & Optimized
        </small>
        <small class="text-white-50">v2.0.1 - Fuzzy Logic</small>
    </div>
</div>
<div class="content flex-grow-1">