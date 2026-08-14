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

<div class="auth-wrapper">

    <!-- ── Panneau gauche décoratif ── -->
    <div class="auth-panel-left">
        <i class="fa-solid fa-book-open-reader panel-icon"></i>
        <h2 class="panel-title">Œuvres Littéraires<br>par QR Code</h2>
        <p class="panel-subtitle">Explorez, gérez et partagez des œuvres littéraires avec des codes QR instantanés.</p>

        <div class="panel-features">
            <div class="panel-feature">
                <i class="fa-solid fa-book"></i>
                <span>Catalogue complet d'œuvres</span>
            </div>
            <div class="panel-feature">
                <i class="fa-solid fa-qrcode"></i>
                <span>Génération de QR codes</span>
            </div>
            <div class="panel-feature">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Espace sécurisé et personnel</span>
            </div>
        </div>
    </div>

    <!-- ── Formulaire connexion ── -->
    <div class="auth-card">

        <div class="auth-header">
            <h1>Bon retour 👋</h1>
            <p>Connectez-vous à votre espace littéraire</p>
        </div>

        <div class="auth-divider"><span>Connexion</span></div>

        <?php if (!empty($error)): ?>
        <div class="alert-errors">
            <ul><li><?= htmlspecialchars($error) ?></li></ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>?route=auth/login" novalidate>

            <div class="form-group">
                <label for="email">Adresse mail</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-envelope field-icon"></i>
                    <input type="email" id="email" name="email"
                           placeholder="exemple@mail.com"
                           autocomplete="email" required>
                </div>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-lock field-icon"></i>
                    <input type="password" id="mot_de_passe" name="mot_de_passe"
                           placeholder="••••••••"
                           autocomplete="current-password" required>
                    <button type="button" class="toggle-pw" data-target="mot_de_passe" aria-label="Afficher">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-auth" id="submitBtn">
                <i class="fa-solid fa-right-to-bracket"></i>
                Se connecter
            </button>

        </form>

        <p class="auth-switch">
            Pas encore de compte ?
            <a href="<?= BASE_URL ?>?route=auth/register">Créer un compte</a>
        </p>

    </div>
</div>

<script>
// Afficher / masquer mot de passe
document.querySelectorAll('.toggle-pw').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
});

// Animation du bouton au submit
document.querySelector('form').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Connexion…';
    btn.disabled = true;
});
</script>

</body>
</html>
