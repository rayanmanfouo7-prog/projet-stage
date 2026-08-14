<?php $activeRoute = 'oeuvres'; $pageTitle = 'Œuvres littéraires'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Œuvres — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<main class="main-content">
    <?php require_once __DIR__ . '/../layouts/topbar.php'; ?>

    <div class="content">

        <!-- Barre d'outils -->
        <div class="toolbar fade-in">
            <form method="GET" action="" class="search-form">
                <input type="hidden" name="route" value="oeuvre/liste">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" id="searchInput"
                           placeholder="Titre, auteur, genre…"
                           value="<?= htmlspecialchars($search) ?>"
                           autocomplete="off">
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="fa-solid fa-search"></i> Rechercher
                </button>
                <?php if ($search): ?>
                    <a href="<?= BASE_URL ?>?route=oeuvre/liste" class="btn btn-ghost">
                        <i class="fa-solid fa-xmark"></i> Effacer
                    </a>
                <?php endif; ?>
            </form>
            <a href="<?= BASE_URL ?>?route=oeuvre/ajouter" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Nouvelle œuvre
            </a>
        </div>

        <!-- Toast notification -->
        <?php if (isset($_GET['success'])): ?>
        <?php
        $toastData = [
            'ajoute'   => ['icon' => 'fa-circle-check', 'msg' => 'Œuvre ajoutée avec succès.', 'type' => 'success'],
            'modifie'  => ['icon' => 'fa-floppy-disk',  'msg' => 'Modifications enregistrées.', 'type' => 'success'],
            'supprime' => ['icon' => 'fa-trash',         'msg' => 'Œuvre supprimée.',            'type' => 'warning'],
        ];
        $t = $toastData[$_GET['success']] ?? ['icon'=>'fa-check','msg'=>'Opération réussie.','type'=>'success'];
        ?>
        <div class="toast toast-<?= $t['type'] ?>" id="toast">
            <i class="fa-solid <?= $t['icon'] ?>"></i>
            <span><?= $t['msg'] ?></span>
            <button onclick="document.getElementById('toast').remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <?php endif; ?>

        <!-- Tableau -->
        <div class="card fade-in" style="animation-delay:.1s">
            <div class="card-header">
                <h3>
                    <i class="fa-solid fa-book"></i> Liste des œuvres
                    <span class="count-badge"><?= count($oeuvres) ?></span>
                </h3>
                <?php if ($search): ?>
                <span class="search-result-label">Résultats pour « <?= htmlspecialchars($search) ?> »</span>
                <?php endif; ?>
            </div>

            <div class="card-body p-0">
                <?php if (empty($oeuvres)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-book-open"></i>
                    <p><?= $search ? 'Aucun résultat pour cette recherche.' : 'Aucune œuvre enregistrée pour le moment.' ?></p>
                    <?php if (!$search): ?>
                    <a href="<?= BASE_URL ?>?route=oeuvre/ajouter" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i> Ajouter la première
                    </a>
                    <?php endif; ?>
                </div>

                <?php else: ?>
                <div class="table-responsive">
                <table class="data-table" id="oeuvreTable">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Genre</th>
                            <th width="80">Année</th>
                            <th width="130">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($oeuvres as $i => $o): ?>
                        <tr class="table-row-anim" style="animation-delay:<?= $i * 0.04 ?>s">
                            <td class="text-muted row-num"><?= $i + 1 ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>?route=oeuvre/detail&id=<?= $o['id'] ?>" class="link-title">
                                    <?= htmlspecialchars($o['titre']) ?>
                                </a>
                            </td>
                            <td class="text-secondary-val"><?= htmlspecialchars($o['auteur']) ?></td>
                            <td><span class="badge badge-genre-<?= strtolower($o['genre']) ?>"><?= htmlspecialchars($o['genre']) ?></span></td>
                            <td class="text-muted"><?= htmlspecialchars($o['parution']) ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="<?= BASE_URL ?>?route=oeuvre/detail&id=<?= $o['id'] ?>"
                                       class="icon-btn" title="Voir la fiche">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>?route=oeuvre/modifier&id=<?= $o['id'] ?>"
                                       class="icon-btn edit" title="Modifier">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>?route=qrcode/generer&id=<?= $o['id'] ?>"
                                       class="icon-btn qr" title="QR Code">
                                        <i class="fa-solid fa-qrcode"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>?route=oeuvre/supprimer&id=<?= $o['id'] ?>"
                                       class="icon-btn danger del-btn" title="Supprimer"
                                       data-title="<?= htmlspecialchars($o['titre']) ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</main>

<!-- Modal de confirmation suppression -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="modal-icon danger"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <h3>Supprimer cette œuvre ?</h3>
        <p id="deleteModalText">Cette action est irréversible.</p>
        <div class="modal-actions">
            <button class="btn btn-ghost" onclick="closeModal()">Annuler</button>
            <a href="#" id="deleteConfirmBtn" class="btn btn-danger">
                <i class="fa-solid fa-trash"></i> Supprimer
            </a>
        </div>
    </div>
</div>

<script>
// Sidebar toggle
document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});

// Auto-dismiss toast
const toast = document.getElementById('toast');
if (toast) setTimeout(() => toast.classList.add('toast-hide'), 4000);

// Modal suppression
document.querySelectorAll('.del-btn').forEach(btn => {
    btn.addEventListener('click', e => {
        e.preventDefault();
        const title = btn.dataset.title;
        document.getElementById('deleteModalText').textContent =
            `Supprimer « ${title} » ? Cette action est irréversible.`;
        document.getElementById('deleteConfirmBtn').href = btn.href;
        document.getElementById('deleteModal').classList.add('open');
    });
});

function closeModal() {
    document.getElementById('deleteModal').classList.remove('open');
}
document.getElementById('deleteModal').addEventListener('click', e => {
    if (e.target === document.getElementById('deleteModal')) closeModal();
});
</script>
</body>
</html>
