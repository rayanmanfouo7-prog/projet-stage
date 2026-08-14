<?php $activeRoute = 'bibliote'; $pageTitle = 'Bibliothécaires'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothécaires — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<main class="main-content">
    <?php require_once __DIR__ . '/../layouts/topbar.php'; ?>
    <div class="content">

        <div class="toolbar fade-in">
            <h2 class="section-title"><i class="fa-solid fa-user-tie"></i> Bibliothécaires</h2>
            <a href="<?= BASE_URL ?>?route=bibliote/ajouter" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Ajouter
            </a>
        </div>

        <?php if (isset($_GET['success'])): ?>
        <div class="toast toast-success" id="toast">
            <i class="fa-solid fa-circle-check"></i>
            <span><?= ['ajoute'=>'Bibliothécaire ajouté.','modifie'=>'Modifications enregistrées.',
                       'supprime'=>'Bibliothécaire supprimé.'][$_GET['success']] ?? 'OK' ?></span>
            <button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <?php endif; ?>

        <div class="card fade-in" style="animation-delay:.08s">
            <div class="card-header">
                <h3><i class="fa-solid fa-user-tie"></i> Liste
                    <span class="count-badge"><?= count($bibliotecaires) ?></span>
                </h3>
            </div>
            <div class="card-body p-0">
                <?php if (empty($bibliotecaires)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-user-tie"></i>
                    <p>Aucun bibliothécaire enregistré.</p>
                    <a href="<?= BASE_URL ?>?route=bibliote/ajouter" class="btn btn-primary">Ajouter le premier</a>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>#</th><th>Nom</th><th>Email</th><th>Code</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($bibliotecaires as $i => $b): ?>
                    <tr class="table-row-anim" style="animation-delay:<?= $i*0.04 ?>s">
                        <td class="text-muted"><?= $i+1 ?></td>
                        <td>
                            <strong><?= htmlspecialchars($b['NOM'].' '.$b['PRENOM']) ?></strong>
                        </td>
                        <td class="text-secondary-val"><?= htmlspecialchars($b['ADDRESSE_MAIL'] ?? '—') ?></td>
                        <td class="text-muted"><?= htmlspecialchars($b['CODE_BIBLIOTHECAIRE'] ?? '—') ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="<?= BASE_URL ?>?route=bibliote/modifier&id=<?= urlencode($b['ID_BIBLIOTECAIRE']) ?>"
                                   class="icon-btn edit" title="Modifier">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?route=bibliote/supprimer&id=<?= urlencode($b['ID_BIBLIOTECAIRE']) ?>"
                                   class="icon-btn danger del-btn"
                                   data-title="<?= htmlspecialchars($b['NOM'].' '.$b['PRENOM']) ?>">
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

<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="modal-icon danger"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <h3>Supprimer ce bibliothécaire ?</h3>
        <p id="deleteModalText">Cette action est irréversible.</p>
        <div class="modal-actions">
            <button class="btn btn-ghost" onclick="closeModal()">Annuler</button>
            <a href="#" id="confirmDelete" class="btn btn-danger">
                <i class="fa-solid fa-trash"></i> Supprimer
            </a>
        </div>
    </div>
</div>

<script>
document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});
const toast = document.getElementById('toast');
if (toast) setTimeout(() => toast.classList.add('toast-hide'), 4000);
document.querySelectorAll('.del-btn').forEach(btn => {
    btn.addEventListener('click', e => {
        e.preventDefault();
        document.getElementById('deleteModalText').textContent =
            `Supprimer « ${btn.dataset.title} » ?`;
        document.getElementById('confirmDelete').href = btn.href;
        document.getElementById('deleteModal').classList.add('open');
    });
});
function closeModal() { document.getElementById('deleteModal').classList.remove('open'); }
document.getElementById('deleteModal').addEventListener('click', e => {
    if (e.target === document.getElementById('deleteModal')) closeModal();
});
</script>
</body>
</html>
