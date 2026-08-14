<?php $activeRoute = 'dashboard'; $pageTitle = 'Dashboard'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<main class="main-content">
    <?php require_once __DIR__ . '/../layouts/topbar.php'; ?>

    <div class="content">

        <!-- Bannière -->
        <div class="welcome-banner fade-in">
            <div>
                <h2>Bonjour, <?= htmlspecialchars($_SESSION['user']['prenom']) ?> 👋</h2>
                <p>Bienvenue sur votre espace de gestion des œuvres littéraires.</p>
            </div>
            <i class="fa-solid fa-feather-pointed banner-icon"></i>
        </div>

        <!-- Stats — 5 cartes alignées MCD -->
        <div class="stats-grid fade-in" style="animation-delay:.05s">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fa-solid fa-book"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalOeuvres ?></span>
                    <span class="stat-label">Œuvres</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon gold"><i class="fa-solid fa-qrcode"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalQr ?></span>
                    <span class="stat-label">QR Codes actifs</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fa-solid fa-users"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalVisiteurs ?></span>
                    <span class="stat-label">Visiteurs</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fa-solid fa-tags"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalCategories ?></span>
                    <span class="stat-label">Catégories</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(224,168,74,0.12);color:#e0a84a">
                    <i class="fa-solid fa-eye"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalConsultations ?></span>
                    <span class="stat-label">Consultations</span>
                </div>
            </div>
        </div>

        <!-- Grille basse -->
        <div class="bottom-grid fade-in" style="animation-delay:.1s">

            <!-- Dernières œuvres -->
            <section class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-clock-rotate-left"></i> Dernières œuvres</h3>
                    <a href="<?= BASE_URL ?>?route=oeuvre/liste" class="btn-link">Voir tout →</a>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <thead>
                            <tr><th>Titre</th><th>Auteur</th><th>Catégorie</th><th>Année</th><th>QR</th></tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($dernieresOeuvres)): ?>
                            <?php foreach ($dernieresOeuvres as $o): ?>
                            <tr>
                                <td>
                                    <a href="<?= BASE_URL ?>?route=oeuvre/detail&id=<?= urlencode($o['OEUVRE_LITTTERAIRE']) ?>"
                                       class="link-title">
                                        <?= htmlspecialchars($o['TITRE_OEUVRE']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($o['AUTEUR_OEUVRE']) ?></td>
                                <td><span class="badge"><?= htmlspecialchars($o['NOM_CATEGORIE'] ?? '—') ?></span></td>
                                <td class="text-muted"><?= htmlspecialchars($o['DATE_DE_PUBLICATION'] ?? '—') ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>?route=qrcode/generer&id=<?= urlencode($o['OEUVRE_LITTTERAIRE']) ?>"
                                       class="icon-btn" title="QR Code">
                                        <i class="fa-solid fa-qrcode"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="empty-row">Aucune œuvre enregistrée.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Actions rapides -->
            <section class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-bolt"></i> Actions rapides</h3>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <a href="<?= BASE_URL ?>?route=oeuvre/ajouter" class="quick-btn">
                            <i class="fa-solid fa-plus"></i><span>Nouvelle œuvre</span>
                        </a>
                        <a href="<?= BASE_URL ?>?route=qrcode" class="quick-btn">
                            <i class="fa-solid fa-qrcode"></i><span>Galerie QR</span>
                        </a>
                        <a href="<?= BASE_URL ?>?route=bibliote/liste" class="quick-btn">
                            <i class="fa-solid fa-user-tie"></i><span>Bibliothécaires</span>
                        </a>
                        <a href="<?= BASE_URL ?>?route=profil" class="quick-btn">
                            <i class="fa-solid fa-user-pen"></i><span>Mon profil</span>
                        </a>
                    </div>
                </div>
            </section>

        </div>
    </div>
</main>

<script>
document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});
</script>
</body>
</html>
