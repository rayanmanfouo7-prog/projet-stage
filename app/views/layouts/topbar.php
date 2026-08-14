<?php
/**
 * Topbar partagée.
 * $pageTitle doit être défini dans la vue parente.
 */
?>
<header class="topbar">
    <div class="topbar-left">
        <button class="menu-toggle" id="menuToggle" aria-label="Menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <h1 class="page-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h1>
    </div>
    <div class="topbar-right">
        <div class="topbar-user">
            <i class="fa-solid fa-circle-user"></i>
            <span><?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></span>
        </div>
    </div>
</header>
