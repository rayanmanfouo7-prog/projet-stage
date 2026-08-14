<?php $activeRoute = 'profil'; $pageTitle = 'Mon profil'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<main class="main-content">
    <?php require_once __DIR__ . '/../layouts/topbar.php'; ?>

    <div class="content">

        <!-- Avatar + nom -->
        <div class="profil-header">
            <div class="profil-avatar">
                <?= strtoupper(mb_substr($_SESSION['user']['prenom'], 0, 1)) . strtoupper(mb_substr($_SESSION['user']['nom'], 0, 1)) ?>
            </div>
            <div>
                <h2><?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></h2>
                <p><?= htmlspecialchars($_SESSION['user']['email']) ?></p>
            </div>
        </div>

        <!-- Notifications -->
        <?php if (!empty($success)): ?>
        <div class="alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
        <div class="alert-errors-box">
            <?php foreach ($errors as $e): ?>
                <p><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="profil-grid">

            <!-- Formulaire de modification -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-user-pen"></i> Modifier mes informations</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= BASE_URL ?>?route=profil/modifier" novalidate>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="nom">Nom</label>
                                <input type="text" id="nom" name="nom"
                                       value="<?= htmlspecialchars($_SESSION['user']['nom']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="prenom">Prénom</label>
                                <input type="text" id="prenom" name="prenom"
                                       value="<?= htmlspecialchars($_SESSION['user']['prenom']) ?>" required>
                            </div>
                            <div class="form-group full">
                                <label for="email">Adresse mail</label>
                                <input type="email" id="email" name="email"
                                       value="<?= htmlspecialchars($_SESSION['user']['email']) ?>" required>
                            </div>
                        </div>

                        <hr class="form-sep">
                        <p class="form-section-label"><i class="fa-solid fa-lock"></i> Changer le mot de passe
                            <span class="text-muted">(laisser vide pour ne pas changer)</span></p>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="mot_de_passe">Nouveau mot de passe</label>
                                <input type="password" id="mot_de_passe" name="mot_de_passe"
                                       placeholder="••••••••" autocomplete="new-password">
                            </div>
                            <div class="form-group">
                                <label for="confirmation">Confirmer</label>
                                <input type="password" id="confirmation" name="confirmation"
                                       placeholder="••••••••" autocomplete="new-password">
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Infos de session -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-circle-info"></i> Informations du compte</h3>
                </div>
                <div class="card-body">
                    <div class="info-list">
                        <div class="info-row">
                            <span class="info-label">ID</span>
                            <span class="info-val text-muted" style="font-size:0.75rem;">
                                <?= htmlspecialchars($_SESSION['user']['id']) ?>
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Nom complet</span>
                            <span class="info-val"><?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email</span>
                            <span class="info-val"><?= htmlspecialchars($_SESSION['user']['email']) ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Statut</span>
                            <span class="info-val"><span class="badge badge-green">Connecté</span></span>
                        </div>
                    </div>

                    <hr class="form-sep">

                    <a href="<?= BASE_URL ?>?route=auth/logout" class="btn btn-danger w-full">
                        <i class="fa-solid fa-right-from-bracket"></i> Se déconnecter
                    </a>
                </div>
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
