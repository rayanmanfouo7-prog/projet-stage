<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="auth-card">

    <!-- En-tête -->
    <div class="auth-header">
        <i class="fa-solid fa-feather-pointed auth-logo"></i>
        <h1><?= APP_NAME ?></h1>
        <p>Créez votre compte pour accéder aux œuvres</p>
    </div>

    <div class="auth-divider"><span>Inscription</span></div>

    <!-- Erreurs de validation -->
    <?php if (!empty($errors)): ?>
    <div class="alert-errors">
        <ul>
            <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- Formulaire (reprend les champs de l'ancien inscription.php) -->
    <form method="POST" action="<?= BASE_URL ?>?route=auth/register" novalidate>

        <!-- Nom & Prénom sur la même ligne -->
        <div class="form-row">
            <div class="form-group">
                <label for="nom">Nom</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-user"></i>
                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        placeholder="Dupont"
                        value="<?= htmlspecialchars($old['nom'] ?? '') ?>"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-user"></i>
                    <input
                        type="text"
                        id="prenom"
                        name="prenom"
                        placeholder="Jean"
                        value="<?= htmlspecialchars($old['prenom'] ?? '') ?>"
                        required
                    >
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="email">Adresse mail</label>
            <div class="input-wrap">
                <i class="fa-solid fa-envelope"></i>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="exemple@mail.com"
                    value="<?= htmlspecialchars($old['email'] ?? '') ?>"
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
                    autocomplete="new-password"
                    required
                >
            </div>
            <p class="password-hint">Minimum 8 caractères</p>
        </div>

        <div class="form-group">
            <label for="confirmation">Confirmer le mot de passe</label>
            <div class="input-wrap">
                <i class="fa-solid fa-lock"></i>
                <input
                    type="password"
                    id="confirmation"
                    name="confirmation"
                    placeholder="••••••••"
                    autocomplete="new-password"
                    required
                >
            </div>
        </div>

        <button type="submit" class="btn-auth">
            <i class="fa-solid fa-user-plus"></i>
            Créer mon compte
        </button>

    </form>

    <p class="auth-switch">
        Déjà inscrit ?
        <a href="<?= BASE_URL ?>?route=auth/login">Se connecter</a>
    </p>

</div>

</body>
</html>
