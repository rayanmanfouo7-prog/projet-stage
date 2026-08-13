<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="auth-card">

    <!-- En-tête -->
    <div class="auth-header">
        <i class="fa-solid fa-book-open-reader auth-logo"></i>
        <h1><?= APP_NAME ?></h1>
        <p>Connectez-vous à votre espace littéraire</p>
    </div>

    <div class="auth-divider"><span>Connexion</span></div>

    <!-- Erreur -->
    <?php if (!empty($error)): ?>
    <div class="alert-errors">
        <ul><li><?= htmlspecialchars($error) ?></li></ul>
    </div>
    <?php endif; ?>

    <!-- Formulaire -->
    <form method="POST" action="<?= BASE_URL ?>?route=auth/login" novalidate>

        <div class="form-group">
            <label for="email">Adresse mail</label>
            <div class="input-wrap">
                <i class="fa-solid fa-envelope"></i>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="exemple@mail.com"
                    autocomplete="email"
                    required
                >
            </div>
        </div>

        <div class="form-group">
            <label for="mot_de_passe">Mot de passe</label>
            <div class="input-wrap">
                <i class="fa-solid fa-lock"></i>
                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    required
                >
            </div>
        </div>

        <button type="submit" class="btn-auth">
            <i class="fa-solid fa-right-to-bracket"></i>
            Se connecter
        </button>

    </form>

    <p class="auth-switch">
        Pas encore de compte ?
        <a href="<?= BASE_URL ?>?route=auth/register">Créer un compte</a>
    </p>

</div>

</body>
</html>
