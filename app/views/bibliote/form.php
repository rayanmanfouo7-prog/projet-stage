<?php
$activeRoute = 'bibliote';
$pageTitle   = ($mode === 'ajouter') ? 'Ajouter un bibliothécaire' : 'Modifier le bibliothécaire';
$actionUrl   = BASE_URL . ($mode === 'ajouter' ? '?route=bibliote/ajouter' : '?route=bibliote/modifier');
$v = [
    'id'     => $bib['ID_BIBLIOTECAIRE'] ?? '',
    'nom'    => $bib['NOM']              ?? '',
    'prenom' => $bib['PRENOM']           ?? '',
    'email'  => $bib['ADDRESSE_MAIL']    ?? '',
    'code'   => $bib['CODE_BIBLIOTHECAIRE'] ?? '',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<main class="main-content">
    <?php require_once __DIR__ . '/../layouts/topbar.php'; ?>
    <div class="content">

        <div class="breadcrumb fade-in">
            <a href="<?= BASE_URL ?>?route=bibliote/liste">
                <i class="fa-solid fa-user-tie"></i> Bibliothécaires
            </a>
            <i class="fa-solid fa-chevron-right" style="font-size:.65rem"></i>
            <span><?= $pageTitle ?></span>
        </div>

        <?php if (!empty($errors)): ?>
        <div class="alert-errors-box fade-in">
            <?php foreach ($errors as $e): ?>
                <p><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="card fade-in" style="animation-delay:.08s">
            <div class="card-header">
                <h3>
                    <i class="fa-solid <?= $mode === 'ajouter' ? 'fa-user-plus' : 'fa-user-pen' ?>"></i>
                    <?= $pageTitle ?>
                </h3>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= $actionUrl ?>" novalidate>
                    <?php if ($mode === 'modifier'): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($v['id']) ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nom">Nom <span class="req">*</span></label>
                            <input type="text" id="nom" name="nom"
                                   value="<?= htmlspecialchars($v['nom']) ?>"
                                   placeholder="Martin" required>
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom <span class="req">*</span></label>
                            <input type="text" id="prenom" name="prenom"
                                   value="<?= htmlspecialchars($v['prenom']) ?>"
                                   placeholder="Sophie" required>
                        </div>
                        <div class="form-group full">
                            <label for="email">Adresse mail <span class="req">*</span></label>
                            <input type="email" id="email" name="email"
                                   value="<?= htmlspecialchars($v['email']) ?>"
                                   placeholder="sophie@bibliotheque.fr" required>
                        </div>
                        <div class="form-group">
                            <label for="mot_de_passe">
                                Mot de passe
                                <?= $mode === 'modifier' ? '<span class="text-muted">(laisser vide = inchangé)</span>' : '<span class="req">*</span>' ?>
                            </label>
                            <input type="password" id="mot_de_passe" name="mot_de_passe"
                                   placeholder="••••••••"
                                   <?= $mode === 'ajouter' ? 'required' : '' ?>>
                        </div>
                        <div class="form-group">
                            <label for="code">Code bibliothécaire</label>
                            <input type="number" id="code" name="code"
                                   value="<?= htmlspecialchars($v['code']) ?>"
                                   placeholder="12345">
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="<?= BASE_URL ?>?route=bibliote/liste" class="btn btn-ghost">
                            <i class="fa-solid fa-arrow-left"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid <?= $mode === 'ajouter' ? 'fa-user-plus' : 'fa-floppy-disk' ?>"></i>
                            <?= $mode === 'ajouter' ? 'Enregistrer' : 'Sauvegarder' ?>
                        </button>
                    </div>
                </form>
            </div>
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
