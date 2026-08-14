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

<div class="auth-wrapper">

    <!-- ── Panneau gauche décoratif ── -->
    <div class="auth-panel-left">
        <i class="fa-solid fa-feather-pointed panel-icon"></i>
        <h2 class="panel-title">Rejoignez la<br>bibliothèque</h2>
        <p class="panel-subtitle">Créez votre compte et commencez à enrichir votre catalogue d'œuvres littéraires dès aujourd'hui.</p>

        <div class="panel-features">
            <div class="panel-feature">
                <i class="fa-solid fa-user-plus"></i>
                <span>Inscription gratuite</span>
            </div>
            <div class="panel-feature">
                <i class="fa-solid fa-book-bookmark"></i>
                <span>Gérez vos œuvres</span>
            </div>
            <div class="panel-feature">
                <i class="fa-solid fa-qrcode"></i>
                <span>QR codes illimités</span>
            </div>
        </div>
    </div>

    <!-- ── Formulaire inscription ── -->
    <div class="auth-card">

        <div class="auth-header">
            <h1>Créer un compte</h1>
            <p>Remplissez le formulaire pour commencer</p>
        </div>

        <div class="auth-divider"><span>Inscription</span></div>

        <?php if (!empty($errors)): ?>
        <div class="alert-errors">
            <ul>
                <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>?route=auth/register" novalidate>

            <!-- Nom & Prénom -->
            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user field-icon"></i>
                        <input type="text" id="nom" name="nom" placeholder="Dupont"
                               value="<?= htmlspecialchars($old['nom'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user field-icon"></i>
                        <input type="text" id="prenom" name="prenom" placeholder="Jean"
                               value="<?= htmlspecialchars($old['prenom'] ?? '') ?>" required>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Adresse mail</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-envelope field-icon"></i>
                    <input type="email" id="email" name="email" placeholder="exemple@mail.com"
                           value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                           autocomplete="email" required>
                </div>
            </div>

            <!-- Mot de passe -->
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-lock field-icon"></i>
                    <input type="password" id="mot_de_passe" name="mot_de_passe"
                           placeholder="••••••••" autocomplete="new-password" required>
                    <button type="button" class="toggle-pw" data-target="mot_de_passe" aria-label="Afficher">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <!-- Barre de force -->
                <div class="password-strength">
                    <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                    <span class="strength-label" id="strengthLabel">Saisir un mot de passe</span>
                </div>
            </div>

            <!-- Confirmation -->
            <div class="form-group">
                <label for="confirmation">Confirmer le mot de passe</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-lock field-icon"></i>
                    <input type="password" id="confirmation" name="confirmation"
                           placeholder="••••••••" autocomplete="new-password" required>
                    <button type="button" class="toggle-pw" data-target="confirmation" aria-label="Afficher">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-auth" id="submitBtn">
                <i class="fa-solid fa-user-plus"></i>
                Créer mon compte
            </button>

        </form>

        <p class="auth-switch">
            Déjà inscrit ?
            <a href="<?= BASE_URL ?>?route=auth/login">Se connecter</a>
        </p>

    </div>
</div>

<script>
// ── Afficher / masquer mots de passe ──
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

// ── Barre de force du mot de passe ──
const pwInput    = document.getElementById('mot_de_passe');
const fill       = document.getElementById('strengthFill');
const label      = document.getElementById('strengthLabel');
const confirmIn  = document.getElementById('confirmation');

const levels = [
    { w: '0%',   color: 'transparent', txt: 'Saisir un mot de passe',        txtColor: '#454545' },
    { w: '25%',  color: '#e05656',     txt: 'Faible — trop court',            txtColor: '#e05656' },
    { w: '50%',  color: '#e09556',     txt: 'Moyen — ajoutez des chiffres',   txtColor: '#e09556' },
    { w: '75%',  color: '#c8d456',     txt: 'Bon — ajoutez des symboles',     txtColor: '#c8d456' },
    { w: '100%', color: '#4caf82',     txt: 'Excellent !',                    txtColor: '#4caf82' },
];

function getScore(pw) {
    if (!pw) return 0;
    let score = 0;
    if (pw.length >= 8)  score++;
    if (/[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;
    return score;
}

pwInput.addEventListener('input', () => {
    const score = getScore(pwInput.value);
    const lv = levels[score];
    fill.style.width = lv.w;
    fill.style.backgroundColor = lv.color;
    label.textContent = lv.txt;
    label.style.color = lv.txtColor;
});

// ── Vérification correspondance en temps réel ──
confirmIn.addEventListener('input', () => {
    if (confirmIn.value && confirmIn.value !== pwInput.value) {
        confirmIn.style.borderColor = '#e05656';
    } else if (confirmIn.value && confirmIn.value === pwInput.value) {
        confirmIn.style.borderColor = '#4caf82';
    } else {
        confirmIn.style.borderColor = '';
    }
});

// ── Animation submit ──
document.querySelector('form').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Création…';
    btn.disabled = true;
});
</script>

</body>
</html>
