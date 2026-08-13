<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Œuvres Littéraires QR</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ════════════════════════════════
     SIDEBAR
════════════════════════════════ -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="fa-solid fa-book-open"></i>
        <span>LittéraireQR</span>
    </div>

    <nav class="sidebar-nav">
        <p class="nav-section-title">Menu principal</p>
        <a href="#" class="nav-item active">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="<?= BASE_URL ?>?route=oeuvre/liste" class="nav-item">
            <i class="fa-solid fa-book"></i> Œuvres
        </a>
        <a href="<?= BASE_URL ?>?route=oeuvre/ajouter" class="nav-item">
            <i class="fa-solid fa-plus-circle"></i> Ajouter une œuvre
        </a>
        <a href="<?= BASE_URL ?>?route=qrcode" class="nav-item">
            <i class="fa-solid fa-qrcode"></i> QR Codes
        </a>

        <p class="nav-section-title">Compte</p>
        <a href="<?= BASE_URL ?>?route=profil" class="nav-item">
            <i class="fa-solid fa-user"></i> Mon profil
        </a>
        <a href="<?= BASE_URL ?>?route=logout" class="nav-item logout">
            <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
        </a>
    </nav>
</aside>

<!-- ════════════════════════════════
     CONTENU PRINCIPAL
════════════════════════════════ -->
<main class="main-content">

    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" id="menuToggle">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="page-title">Dashboard</h1>
        </div>
        <div class="topbar-right">
            <div class="topbar-user">
                <i class="fa-solid fa-circle-user"></i>
                <span><?= htmlspecialchars($_SESSION['user']['prenom'] ?? 'Visiteur') ?></span>
            </div>
        </div>
    </header>

    <!-- Contenu -->
    <div class="content">

        <!-- Message de bienvenue -->
        <div class="welcome-banner">
            <div>
                <h2>Bonjour, <?= htmlspecialchars($_SESSION['user']['prenom'] ?? 'Visiteur') ?> 👋</h2>
                <p>Bienvenue sur votre espace de gestion des œuvres littéraires.</p>
            </div>
            <i class="fa-solid fa-feather-pointed banner-icon"></i>
        </div>

        <!-- ── Cartes statistiques ── -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-book"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalOeuvres ?? 0 ?></span>
                    <span class="stat-label">Œuvres enregistrées</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon gold">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalQr ?? 0 ?></span>
                    <span class="stat-label">QR Codes générés</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalVisiteurs ?? 0 ?></span>
                    <span class="stat-label">Visiteurs inscrits</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalGenres ?? 0 ?></span>
                    <span class="stat-label">Genres littéraires</span>
                </div>
            </div>
        </div>

        <!-- ── Grille : dernières œuvres + actions rapides ── -->
        <div class="bottom-grid">

            <!-- Tableau des dernières œuvres -->
            <section class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-clock-rotate-left"></i> Dernières œuvres ajoutées</h3>
                    <a href="<?= BASE_URL ?>?route=oeuvre/liste" class="btn-link">Voir tout →</a>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Auteur</th>
                                <th>Genre</th>
                                <th>Année</th>
                                <th>QR</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($dernieresOeuvres)): ?>
                            <?php foreach ($dernieresOeuvres as $oeuvre): ?>
                            <tr>
                                <td><?= htmlspecialchars($oeuvre['titre']) ?></td>
                                <td><?= htmlspecialchars($oeuvre['auteur']) ?></td>
                                <td><span class="badge"><?= htmlspecialchars($oeuvre['genre']) ?></span></td>
                                <td><?= htmlspecialchars($oeuvre['parution']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>?route=qrcode&id=<?= $oeuvre['id'] ?>" class="icon-btn" title="Générer QR">
                                        <i class="fa-solid fa-qrcode"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-row">Aucune œuvre enregistrée pour le moment.</td>
                            </tr>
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
                            <i class="fa-solid fa-plus"></i>
                            <span>Nouvelle œuvre</span>
                        </a>
                        <a href="<?= BASE_URL ?>?route=qrcode/generer" class="quick-btn">
                            <i class="fa-solid fa-qrcode"></i>
                            <span>Générer QR Code</span>
                        </a>
                        <a href="<?= BASE_URL ?>?route=oeuvre/liste" class="quick-btn">
                            <i class="fa-solid fa-list"></i>
                            <span>Liste des œuvres</span>
                        </a>
                        <a href="<?= BASE_URL ?>?route=profil" class="quick-btn">
                            <i class="fa-solid fa-user-pen"></i>
                            <span>Mon profil</span>
                        </a>
                    </div>
                </div>
            </section>

        </div>
    </div>
</main>

<script>
    // Toggle sidebar sur mobile
    document.getElementById('menuToggle').addEventListener('click', function () {
        document.querySelector('.sidebar').classList.toggle('open');
    });
</script>

</body>
</html>
