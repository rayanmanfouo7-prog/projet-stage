<?php $active = $activeRoute ?? ''; ?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="fa-solid fa-book-open"></i>
        <span>LittéraireQR</span>
    </div>

    <nav class="sidebar-nav">
        <p class="nav-section-title">Menu principal</p>

        <a href="<?= BASE_URL ?>?route=dashboard"
           class="nav-item <?= $active === 'dashboard' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>

        <a href="<?= BASE_URL ?>?route=oeuvre/liste"
           class="nav-item <?= $active === 'oeuvres' ? 'active' : '' ?>">
            <i class="fa-solid fa-book"></i> Œuvres
        </a>

        <a href="<?= BASE_URL ?>?route=oeuvre/ajouter"
           class="nav-item <?= $active === 'oeuvre-ajouter' ? 'active' : '' ?>">
            <i class="fa-solid fa-plus-circle"></i> Ajouter une œuvre
        </a>

        <a href="<?= BASE_URL ?>?route=qrcode"
           class="nav-item <?= $active === 'qrcode' ? 'active' : '' ?>">
            <i class="fa-solid fa-qrcode"></i> QR Codes
        </a>

        <p class="nav-section-title">Gestion</p>

        <a href="<?= BASE_URL ?>?route=bibliote/liste"
           class="nav-item <?= $active === 'bibliote' ? 'active' : '' ?>">
            <i class="fa-solid fa-user-tie"></i> Bibliothécaires
        </a>

        <p class="nav-section-title">Compte</p>

        <a href="<?= BASE_URL ?>?route=profil"
           class="nav-item <?= $active === 'profil' ? 'active' : '' ?>">
            <i class="fa-solid fa-user"></i> Mon profil
        </a>

        <a href="<?= BASE_URL ?>?route=auth/logout" class="nav-item logout">
            <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
        </a>
    </nav>
</aside>
