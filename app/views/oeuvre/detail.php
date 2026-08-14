<?php
/**
 * Vue fiche œuvre — PUBLIQUE (accessible sans compte via QR code)
 * $estConnecte : bool — passé par OeuvreController::detail()
 * Les actions Modifier/Supprimer sont masquées si non connecté.
 */

// Layout conditionnel : sidebar + topbar seulement si connecté
$activeRoute = 'oeuvres';
$pageTitle   = htmlspecialchars($oeuvre['titre']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($oeuvre['titre']) ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <?php if (!$estConnecte): ?>
    <!-- Style override pour la version publique sans sidebar -->
    <style>
        body { display: block; }
        .main-content { margin-left: 0; }
        .public-topbar {
            background: #0d0d0d;
            border-bottom: 1px solid #252525;
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .public-brand {
            display: flex; align-items: center; gap: 10px;
            font-size: 1rem; font-weight: 700; color: #c8a45a;
            text-decoration: none;
        }
        .public-brand i { font-size: 1.2rem; }
    </style>
    <?php endif; ?>
</head>
<body>

<?php if ($estConnecte): ?>
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<?php endif; ?>

<main class="main-content">

    <?php if ($estConnecte): ?>
        <?php require_once __DIR__ . '/../layouts/topbar.php'; ?>
    <?php else: ?>
        <!-- Topbar publique minimaliste -->
        <nav class="public-topbar">
            <a href="<?= BASE_URL ?>?route=auth/login" class="public-brand">
                <i class="fa-solid fa-book-open"></i>
                <?= APP_NAME ?>
            </a>
            <a href="<?= BASE_URL ?>?route=auth/login" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-right-to-bracket"></i> Se connecter
            </a>
        </nav>
    <?php endif; ?>

    <div class="content">

        <!-- Breadcrumb -->
        <div class="breadcrumb fade-in">
            <?php if ($estConnecte): ?>
                <a href="<?= BASE_URL ?>?route=oeuvre/liste">
                    <i class="fa-solid fa-book"></i> Œuvres
                </a>
                <i class="fa-solid fa-chevron-right" style="font-size:.65rem"></i>
            <?php endif; ?>
            <span><?= htmlspecialchars($oeuvre['titre']) ?></span>
        </div>

        <div class="detail-grid">

            <!-- ── Fiche principale ── -->
            <div class="card fade-in">
                <div class="card-header">
                    <h3><i class="fa-solid fa-book-open"></i> Fiche de l'œuvre</h3>

                    <?php if ($estConnecte): ?>
                    <div class="header-actions">
                        <a href="<?= BASE_URL ?>?route=oeuvre/modifier&id=<?= $oeuvre['id'] ?>"
                           class="btn btn-secondary btn-sm">
                            <i class="fa-solid fa-pen"></i> Modifier
                        </a>
                        <a href="<?= BASE_URL ?>?route=qrcode/generer&id=<?= $oeuvre['id'] ?>"
                           class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-qrcode"></i> QR Code
                        </a>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="card-body">

                    <div class="book-cover-row">
                        <div class="book-cover-art">
                            <i class="fa-solid fa-book"></i>
                            <span class="book-cover-year">
                                <?= htmlspecialchars($oeuvre['parution'] ?: '—') ?>
                            </span>
                        </div>
                        <div>
                            <div class="detail-title"><?= htmlspecialchars($oeuvre['titre']) ?></div>
                            <p class="detail-author">
                                <i class="fa-solid fa-feather-pointed"
                                   style="color:var(--gold);font-size:.8rem;margin-right:5px"></i>
                                <?= htmlspecialchars($oeuvre['auteur']) ?>
                            </p>
                            <div class="detail-meta">
                                <span class="badge"><?= htmlspecialchars($oeuvre['genre']) ?></span>
                                <?php if ($oeuvre['parution']): ?>
                                <span class="meta-chip">
                                    <i class="fa-solid fa-calendar"></i>
                                    <?= htmlspecialchars($oeuvre['parution']) ?>
                                </span>
                                <?php endif; ?>
                                <?php if ($oeuvre['themes']): ?>
                                <span class="meta-chip">
                                    <i class="fa-solid fa-tags"></i>
                                    <?= htmlspecialchars($oeuvre['themes']) ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?php if ($oeuvre['description']): ?>
                    <div class="detail-section">
                        <h4><i class="fa-solid fa-align-left"></i> Résumé</h4>
                        <p class="detail-text">
                            <?= nl2br(htmlspecialchars($oeuvre['description'])) ?>
                        </p>
                    </div>
                    <?php endif; ?>

                    <?php if ($oeuvre['autre_oeuvre']): ?>
                    <div class="detail-section">
                        <h4><i class="fa-solid fa-layer-group"></i> Autres œuvres de l'auteur</h4>
                        <p class="detail-text">
                            <?= nl2br(htmlspecialchars($oeuvre['autre_oeuvre'])) ?>
                        </p>
                    </div>
                    <?php endif; ?>

                </div>
            </div>

            <!-- ── Colonne droite ── -->
            <div style="display:flex;flex-direction:column;gap:16px;">

                <!-- QR Code -->
                <div class="card qr-card fade-in" style="animation-delay:.1s">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-qrcode"></i> QR Code</h3>
                    </div>
                    <div class="card-body center">
                        <?php
                        $urlFiche = BASE_URL . '?route=oeuvre/detail&id=' . $oeuvre['id'];
                        $qrUrl    = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data='
                                    . urlencode($urlFiche);
                        ?>
                        <div class="qr-img-wrap">
                            <img src="<?= $qrUrl ?>" alt="QR Code de la fiche" class="qr-img">
                        </div>
                        <p class="qr-hint">Scannez pour partager cette fiche</p>
                        <a href="<?= $qrUrl ?>&format=png"
                           download="qr-<?= $oeuvre['id'] ?>.png"
                           class="btn btn-primary btn-sm mt">
                            <i class="fa-solid fa-download"></i> Télécharger
                        </a>
                        <?php if ($estConnecte): ?>
                        <a href="<?= BASE_URL ?>?route=qrcode/generer&id=<?= $oeuvre['id'] ?>"
                           class="btn btn-ghost btn-sm mt">
                            <i class="fa-solid fa-expand"></i> Plein écran
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Actions (connecté seulement) -->
                <?php if ($estConnecte): ?>
                <div class="card fade-in" style="animation-delay:.15s">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-bolt"></i> Actions</h3>
                    </div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
                        <a href="<?= BASE_URL ?>?route=oeuvre/modifier&id=<?= $oeuvre['id'] ?>"
                           class="btn btn-secondary w-full">
                            <i class="fa-solid fa-pen"></i> Modifier l'œuvre
                        </a>
                        <a href="<?= BASE_URL ?>?route=oeuvre/supprimer&id=<?= $oeuvre['id'] ?>"
                           class="btn btn-danger w-full del-confirm"
                           data-title="<?= htmlspecialchars($oeuvre['titre']) ?>">
                            <i class="fa-solid fa-trash"></i> Supprimer
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <!-- Invitation connexion pour visiteur non connecté -->
                <div class="card fade-in" style="animation-delay:.15s">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-user"></i> Espace membre</h3>
                    </div>
                    <div class="card-body" style="text-align:center;padding:24px 18px;">
                        <p style="color:var(--text-secondary);font-size:.85rem;margin-bottom:16px;">
                            Connectez-vous pour gérer les œuvres et générer des QR codes.
                        </p>
                        <a href="<?= BASE_URL ?>?route=auth/login" class="btn btn-primary w-full">
                            <i class="fa-solid fa-right-to-bracket"></i> Se connecter
                        </a>
                        <a href="<?= BASE_URL ?>?route=auth/register"
                           class="btn btn-ghost w-full" style="margin-top:8px;">
                            <i class="fa-solid fa-user-plus"></i> Créer un compte
                        </a>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>

        <!-- Retour -->
        <div class="back-link fade-in" style="animation-delay:.2s">
            <?php if ($estConnecte): ?>
            <a href="<?= BASE_URL ?>?route=oeuvre/liste" class="btn btn-ghost">
                <i class="fa-solid fa-arrow-left"></i> Retour à la liste
            </a>
            <?php else: ?>
            <a href="<?= BASE_URL ?>?route=auth/login" class="btn btn-ghost">
                <i class="fa-solid fa-arrow-left"></i> Accueil
            </a>
            <?php endif; ?>
        </div>

    </div>
</main>

<!-- Modal suppression (connecté seulement) -->
<?php if ($estConnecte): ?>
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="modal-icon danger"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <h3>Supprimer cette œuvre ?</h3>
        <p id="deleteModalText">Cette action est irréversible.</p>
        <div class="modal-actions">
            <button class="btn btn-ghost" onclick="closeModal()">Annuler</button>
            <a href="#" id="confirmDelete" class="btn btn-danger">
                <i class="fa-solid fa-trash"></i> Supprimer
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
<?php if ($estConnecte): ?>
document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});
document.querySelectorAll('.del-confirm').forEach(btn => {
    btn.addEventListener('click', e => {
        e.preventDefault();
        document.getElementById('deleteModalText').textContent =
            `Supprimer « ${btn.dataset.title} » ? Cette action est irréversible.`;
        document.getElementById('confirmDelete').href = btn.href;
        document.getElementById('deleteModal').classList.add('open');
    });
});
function closeModal() { document.getElementById('deleteModal').classList.remove('open'); }
document.getElementById('deleteModal').addEventListener('click', e => {
    if (e.target === document.getElementById('deleteModal')) closeModal();
});
<?php endif; ?>
</script>

</body>
</html>
