<?php $activeRoute = 'qrcode'; $pageTitle = 'Générer un QR Code'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR — <?= htmlspecialchars($oeuvre['titre']) ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<main class="main-content">
    <?php require_once __DIR__ . '/../layouts/topbar.php'; ?>

    <div class="content">

        <div class="breadcrumb fade-in">
            <a href="<?= BASE_URL ?>?route=qrcode">
                <i class="fa-solid fa-qrcode"></i> QR Codes
            </a>
            <i class="fa-solid fa-chevron-right" style="font-size:.65rem"></i>
            <span><?= htmlspecialchars($oeuvre['titre']) ?></span>
        </div>

        <div class="qr-full-wrap">

            <!-- QR grand format -->
            <div class="card qr-full-card fade-in">
                <div class="card-header">
                    <h3><i class="fa-solid fa-qrcode"></i> QR Code — <?= htmlspecialchars($oeuvre['titre']) ?></h3>
                </div>
                <div class="card-body center">

                    <!-- Sélecteur de taille -->
                    <div class="qr-size-tabs" id="sizeTabs">
                        <button class="size-tab active" data-size="300">300px</button>
                        <button class="size-tab" data-size="400">400px</button>
                        <button class="size-tab" data-size="600">600px</button>
                    </div>

                    <div class="qr-frame">
                        <?php $qrBig = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($urlFiche); ?>
                        <img src="<?= $qrBig ?>" alt="QR Code" class="qr-full-img" id="qrPreview">
                        <div class="qr-scan-line"></div>
                    </div>

                    <p class="qr-url">
                        <i class="fa-solid fa-link" style="margin-right:6px;color:var(--gold)"></i>
                        <?= htmlspecialchars($urlFiche) ?>
                    </p>

                    <div class="qr-download-row">
                        <a id="downloadBtn"
                           href="<?= $qrBig ?>&format=png"
                           download="qr-<?= htmlspecialchars($oeuvre['titre']) ?>.png"
                           class="btn btn-primary">
                            <i class="fa-solid fa-download"></i> Télécharger PNG
                        </a>
                        <button class="btn btn-secondary" id="copyUrlBtn">
                            <i class="fa-solid fa-copy"></i> Copier le lien
                        </button>
                    </div>

                </div>
            </div>

            <!-- Infos de l'œuvre -->
            <div style="display:flex;flex-direction:column;gap:16px;">

                <div class="card fade-in" style="animation-delay:.1s">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-book-open"></i> Informations</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-list">
                            <div class="info-row">
                                <span class="info-label">Titre</span>
                                <span class="info-val"><?= htmlspecialchars($oeuvre['titre']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Auteur</span>
                                <span class="info-val"><?= htmlspecialchars($oeuvre['auteur']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Genre</span>
                                <span class="info-val">
                                    <span class="badge"><?= htmlspecialchars($oeuvre['genre']) ?></span>
                                </span>
                            </div>
                            <?php if ($oeuvre['parution']): ?>
                            <div class="info-row">
                                <span class="info-label">Publication</span>
                                <span class="info-val"><?= htmlspecialchars($oeuvre['parution']) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="card fade-in" style="animation-delay:.15s">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-bolt"></i> Navigation</h3>
                    </div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
                        <a href="<?= BASE_URL ?>?route=oeuvre/detail&id=<?= $oeuvre['id'] ?>"
                           class="btn btn-secondary w-full">
                            <i class="fa-solid fa-eye"></i> Voir la fiche
                        </a>
                        <a href="<?= BASE_URL ?>?route=oeuvre/modifier&id=<?= $oeuvre['id'] ?>"
                           class="btn btn-ghost w-full">
                            <i class="fa-solid fa-pen"></i> Modifier l'œuvre
                        </a>
                        <a href="<?= BASE_URL ?>?route=qrcode" class="btn btn-ghost w-full">
                            <i class="fa-solid fa-arrow-left"></i> Retour galerie
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<div class="toast toast-success" id="copyToast" style="display:none">
    <i class="fa-solid fa-circle-check"></i>
    <span>Lien copié dans le presse-papier !</span>
</div>

<script>
document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});

// ── Sélecteur de taille QR ──
const baseUrl  = '<?= 'https://api.qrserver.com/v1/create-qr-code/?data=' . urlencode($urlFiche) ?>';
const preview  = document.getElementById('qrPreview');
const dlBtn    = document.getElementById('downloadBtn');

document.querySelectorAll('.size-tab').forEach(tab => {
    tab.addEventListener('click', () => {
        document.querySelectorAll('.size-tab').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const sz = tab.dataset.size;
        const url = `${baseUrl}&size=${sz}x${sz}`;
        preview.src = url + '&dummy=' + Date.now();
        dlBtn.href  = url + '&format=png';
    });
});

// ── Copier le lien ──
document.getElementById('copyUrlBtn').addEventListener('click', () => {
    navigator.clipboard.writeText('<?= addslashes($urlFiche) ?>').then(() => {
        const t = document.getElementById('copyToast');
        t.style.display = 'flex';
        t.classList.remove('toast-hide');
        setTimeout(() => { t.classList.add('toast-hide'); }, 3000);
    });
});
</script>
</body>
</html>
