<?php $activeRoute = 'qrcode'; $pageTitle = 'QR Codes'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Codes — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<main class="main-content">
    <?php require_once __DIR__ . '/../layouts/topbar.php'; ?>

    <div class="content">

        <!-- Header section -->
        <div class="section-header fade-in">
            <div>
                <h2 class="section-title"><i class="fa-solid fa-qrcode"></i> Galerie des QR Codes</h2>
                <p class="section-sub">Chaque QR code pointe directement vers la fiche de l'œuvre.</p>
            </div>
            <a href="<?= BASE_URL ?>?route=oeuvre/ajouter" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Nouvelle œuvre
            </a>
        </div>

        <?php if (empty($oeuvres)): ?>
        <div class="card fade-in">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fa-solid fa-qrcode"></i>
                    <p>Aucune œuvre — les QR codes apparaîtront ici.</p>
                    <a href="<?= BASE_URL ?>?route=oeuvre/ajouter" class="btn btn-primary">Ajouter une œuvre</a>
                </div>
            </div>
        </div>

        <?php else: ?>
        <div class="qr-gallery">
            <?php foreach ($oeuvres as $i => $o):
                $urlFiche = BASE_URL . '?route=oeuvre/detail&id=' . $o['id'];
                $qrUrl    = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=' . urlencode($urlFiche);
            ?>
            <div class="qr-gallery-item fade-in" style="animation-delay:<?= $i * 0.05 ?>s">

                <!-- QR image cliquable -->
                <a href="<?= BASE_URL ?>?route=qrcode/generer&id=<?= $o['id'] ?>" class="qr-img-link">
                    <img src="<?= $qrUrl ?>"
                         alt="QR <?= htmlspecialchars($o['titre']) ?>"
                         loading="lazy"
                         class="qr-gallery-img">
                    <div class="qr-img-overlay">
                        <i class="fa-solid fa-expand"></i>
                    </div>
                </a>

                <div class="qr-gallery-info">
                    <p class="qr-titre" title="<?= htmlspecialchars($o['titre']) ?>">
                        <?= htmlspecialchars($o['titre']) ?>
                    </p>
                    <p class="qr-auteur"><?= htmlspecialchars($o['auteur']) ?></p>
                    <span class="badge" style="font-size:.65rem;margin-top:4px;">
                        <?= htmlspecialchars($o['genre']) ?>
                    </span>
                </div>

                <div class="qr-gallery-actions">
                    <a href="<?= BASE_URL ?>?route=qrcode/generer&id=<?= $o['id'] ?>"
                       class="btn btn-primary btn-sm" title="Voir en grand">
                        <i class="fa-solid fa-expand"></i> Agrandir
                    </a>
                    <a href="https://api.qrserver.com/v1/create-qr-code/?size=600x600&data=<?= urlencode($urlFiche) ?>&format=png"
                       download="qr-<?= htmlspecialchars($o['titre']) ?>.png"
                       class="btn btn-ghost btn-sm" title="Télécharger">
                        <i class="fa-solid fa-download"></i>
                    </a>
                </div>

            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</main>

<script>
document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});
</script>
</body>
</html>
