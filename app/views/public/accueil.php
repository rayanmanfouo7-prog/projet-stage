<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> — Catalogue des œuvres littéraires</title>
    <meta name="description" content="Découvrez notre catalogue d'œuvres littéraires. Scannez un QR code pour accéder aux fiches détaillées.">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/public.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ══════════════════════════════════════
     NAVBAR PUBLIQUE
══════════════════════════════════════ -->
<nav class="pub-nav" id="navbar">
    <div class="pub-nav-inner">
        <a href="<?= BASE_URL ?>?route=accueil" class="pub-brand">
            <i class="fa-solid fa-book-open"></i>
            <span><?= APP_NAME ?></span>
        </a>

        <div class="pub-nav-links">
            <a href="#catalogue" class="pub-nav-link">Catalogue</a>
            <a href="#auteurs"   class="pub-nav-link">Auteurs</a>
            <a href="#scanner"   class="pub-nav-link">Scanner un QR</a>
        </div>

        <div class="pub-nav-actions">
            <a href="<?= BASE_URL ?>?route=auth/login"
               class="pub-btn-outline">
                <i class="fa-solid fa-right-to-bracket"></i> Connexion
            </a>
            <a href="<?= BASE_URL ?>?route=auth/register"
               class="pub-btn-gold">
                <i class="fa-solid fa-user-plus"></i> S'inscrire
            </a>
        </div>

        <!-- Hamburger mobile -->
        <button class="pub-hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>

    <!-- Menu mobile -->
    <div class="pub-mobile-menu" id="mobileMenu">
        <a href="#catalogue">Catalogue</a>
        <a href="#auteurs">Auteurs</a>
        <a href="#scanner">Scanner un QR</a>
        <hr>
        <a href="<?= BASE_URL ?>?route=auth/login">Se connecter</a>
        <a href="<?= BASE_URL ?>?route=auth/register">S'inscrire</a>
    </div>
</nav>

<!-- ══════════════════════════════════════
     HERO — Section principale
══════════════════════════════════════ -->
<section class="pub-hero">

    <!-- Particules de fond -->
    <div class="pub-hero-bg">
        <div class="hero-orb hero-orb-1"></div>
        <div class="hero-orb hero-orb-2"></div>
        <div class="hero-orb hero-orb-3"></div>
    </div>

    <div class="pub-hero-inner">

        <!-- Texte gauche -->
        <div class="pub-hero-text">
            <span class="pub-hero-tag">
                <i class="fa-solid fa-qrcode"></i> Bibliothèque numérique
            </span>
            <h1 class="pub-hero-title">
                Explorez les<br>
                <span class="pub-hero-highlight">œuvres littéraires</span><br>
                par QR Code
            </h1>
            <p class="pub-hero-subtitle">
                Scannez, découvrez, explorez. Accédez instantanément aux fiches
                complètes des grandes œuvres de la littérature mondiale.
            </p>

            <div class="pub-hero-btns">
                <a href="#catalogue" class="pub-btn-gold pub-btn-lg">
                    <i class="fa-solid fa-book-open"></i>
                    Parcourir le catalogue
                </a>
                <a href="#scanner" class="pub-btn-outline pub-btn-lg">
                    <i class="fa-solid fa-qrcode"></i>
                    Scanner un QR code
                </a>
            </div>

            <!-- Stats rapides -->
            <div class="pub-hero-stats">
                <div class="pub-stat">
                    <span class="pub-stat-num"><?= $totalOeuvres ?? '—' ?></span>
                    <span class="pub-stat-lbl">Œuvres</span>
                </div>
                <div class="pub-stat-sep"></div>
                <div class="pub-stat">
                    <span class="pub-stat-num"><?= $totalAuteurs ?? '—' ?></span>
                    <span class="pub-stat-lbl">Auteurs</span>
                </div>
                <div class="pub-stat-sep"></div>
                <div class="pub-stat">
                    <span class="pub-stat-num"><?= $totalCategories ?? '—' ?></span>
                    <span class="pub-stat-lbl">Genres</span>
                </div>
            </div>
        </div>

        <!-- Visuel droit — livre 3D + QR flottant -->
        <div class="pub-hero-visual">

            <!-- Livre 3D CSS -->
            <div class="pub-book-3d">
                <div class="pub-book-scene">
                    <div class="pub-book">
                        <div class="pub-book-front">
                            <?php if (!empty($oeuvreVedette['IMAGE_OEUVRE'])): ?>
                            <img src="<?= BASE_URL . htmlspecialchars($oeuvreVedette['IMAGE_OEUVRE']) ?>"
                                 alt="Couverture" class="pub-book-cover-img">
                            <?php else: ?>
                            <div class="pub-book-cover-default">
                                <i class="fa-solid fa-feather-pointed"></i>
                                <span><?= htmlspecialchars($oeuvreVedette['TITRE_OEUVRE'] ?? 'Œuvre littéraire') ?></span>
                                <small><?= htmlspecialchars($oeuvreVedette['AUTEUR_OEUVRE'] ?? '') ?></small>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="pub-book-spine">
                            <span><?= htmlspecialchars(mb_substr($oeuvreVedette['TITRE_OEUVRE'] ?? 'Œuvre', 0, 20)) ?></span>
                        </div>
                        <div class="pub-book-back"></div>
                        <div class="pub-book-top"></div>
                        <div class="pub-book-bottom"></div>
                        <div class="pub-book-left"></div>
                        <div class="pub-book-right"></div>
                    </div>
                </div>
            </div>

            <!-- QR flottant -->
            <?php if (!empty($oeuvreVedette)): ?>
            <div class="pub-qr-float">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data=<?= urlencode(BASE_URL . '?route=oeuvre/detail&id=' . $oeuvreVedette['OEUVRE_LITTTERAIRE']) ?>"
                     alt="QR Code">
                <span>Scanner</span>
            </div>
            <?php endif; ?>

            <!-- Badge flottant -->
            <div class="pub-badge-float">
                <i class="fa-solid fa-star"></i>
                <div>
                    <strong>Accès libre</strong>
                    <span>Sans inscription</span>
                </div>
            </div>

        </div>
    </div>

    <!-- Vague de séparation -->
    <div class="pub-hero-wave">
        <svg viewBox="0 0 1440 60" preserveAspectRatio="none">
            <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="#0f0f0f"/>
        </svg>
    </div>
</section>

<!-- ══════════════════════════════════════
     BARRE DE RECHERCHE
══════════════════════════════════════ -->
<section class="pub-search-section" id="recherche">
    <div class="pub-container">
        <form method="GET" action="" class="pub-search-form">
            <input type="hidden" name="route" value="accueil">
            <div class="pub-search-wrap">
                <i class="fa-solid fa-magnifying-glass pub-search-icon"></i>
                <input type="text" name="q"
                       class="pub-search-input"
                       placeholder="Rechercher une œuvre, un auteur, un genre…"
                       value="<?= htmlspecialchars($search ?? '') ?>"
                       autocomplete="off">
                <button type="submit" class="pub-search-btn">
                    Rechercher
                </button>
            </div>
        </form>

        <!-- Filtres catégories -->
        <div class="pub-filters">
            <a href="<?= BASE_URL ?>?route=accueil"
               class="pub-filter <?= empty($filtreCategorie) ? 'active' : '' ?>">
                Tous
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="<?= BASE_URL ?>?route=accueil&cat=<?= urlencode($cat['ID_CATEGORIE']) ?>"
               class="pub-filter <?= ($filtreCategorie === $cat['ID_CATEGORIE']) ? 'active' : '' ?>">
                <?= htmlspecialchars($cat['NOM_CATEGORIE']) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     CATALOGUE — Grille d'œuvres
══════════════════════════════════════ -->
<section class="pub-section" id="catalogue">
    <div class="pub-container">

        <div class="pub-section-header">
            <div>
                <h2 class="pub-section-title">
                    <?= !empty($search) ? 'Résultats pour « '.htmlspecialchars($search).' »' : 'Catalogue des œuvres' ?>
                </h2>
                <p class="pub-section-sub">
                    <?= count($oeuvres) ?> œuvre<?= count($oeuvres) > 1 ? 's' : '' ?> disponible<?= count($oeuvres) > 1 ? 's' : '' ?>
                </p>
            </div>
        </div>

        <?php if (empty($oeuvres)): ?>
        <div class="pub-empty">
            <i class="fa-solid fa-book-open"></i>
            <p>Aucune œuvre trouvée pour cette recherche.</p>
            <a href="<?= BASE_URL ?>?route=accueil" class="pub-btn-outline">
                Voir tout le catalogue
            </a>
        </div>
        <?php else: ?>

        <div class="pub-books-grid">
            <?php foreach ($oeuvres as $i => $o): ?>
            <a href="<?= BASE_URL ?>?route=oeuvre/detail&id=<?= urlencode($o['OEUVRE_LITTTERAIRE']) ?>"
               class="pub-book-card" style="animation-delay:<?= $i * 0.05 ?>s">

                <!-- Couverture -->
                <div class="pub-card-cover">
                    <?php if (!empty($o['IMAGE_OEUVRE'])): ?>
                    <img src="<?= BASE_URL . htmlspecialchars($o['IMAGE_OEUVRE']) ?>"
                         alt="Couverture <?= htmlspecialchars($o['TITRE_OEUVRE']) ?>"
                         class="pub-card-img" loading="lazy">
                    <?php else: ?>
                    <div class="pub-card-cover-default">
                        <div class="pub-card-spine"></div>
                        <div class="pub-card-front-def">
                            <i class="fa-solid fa-book"></i>
                            <span class="pub-card-def-title">
                                <?= htmlspecialchars(mb_substr($o['TITRE_OEUVRE'], 0, 30)) ?>
                            </span>
                            <span class="pub-card-def-author">
                                <?= htmlspecialchars($o['AUTEUR_OEUVRE'] ?? '') ?>
                            </span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Badge catégorie -->
                    <span class="pub-card-badge">
                        <?= htmlspecialchars($o['NOM_CATEGORIE'] ?? 'Littérature') ?>
                    </span>

                    <!-- Overlay hover -->
                    <div class="pub-card-overlay">
                        <i class="fa-solid fa-eye"></i>
                        <span>Voir la fiche</span>
                    </div>
                </div>

                <!-- Infos -->
                <div class="pub-card-info">
                    <h3 class="pub-card-title">
                        <?= htmlspecialchars($o['TITRE_OEUVRE']) ?>
                    </h3>
                    <p class="pub-card-author">
                        <i class="fa-solid fa-feather-pointed"></i>
                        <?= htmlspecialchars($o['AUTEUR_OEUVRE'] ?? '—') ?>
                    </p>
                    <?php if ($o['DATE_DE_PUBLICATION']): ?>
                    <p class="pub-card-year">
                        <i class="fa-solid fa-calendar-days"></i>
                        <?= htmlspecialchars($o['DATE_DE_PUBLICATION']) ?>
                    </p>
                    <?php endif; ?>
                    <?php if (!empty($o['FICHIER_AUDIO'])): ?>
                    <span class="pub-card-audio">
                        <i class="fa-solid fa-headphones"></i> Audio disponible
                    </span>
                    <?php endif; ?>
                </div>

            </a>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>
    </div>
</section>

<!-- ══════════════════════════════════════
     SECTION QR SCANNER
══════════════════════════════════════ -->
<section class="pub-scanner-section" id="scanner">
    <div class="pub-container">
        <div class="pub-scanner-card">
            <div class="pub-scanner-text">
                <span class="pub-scanner-tag">
                    <i class="fa-solid fa-mobile-screen"></i> Mobile & Tablette
                </span>
                <h2>Scannez pour accéder <br>instantanément</h2>
                <p>
                    Chaque œuvre possède son QR code unique. Pointez simplement
                    l'appareil photo de votre téléphone pour ouvrir la fiche complète —
                    résumé, auteur, genre, audio.
                </p>
                <div class="pub-scanner-steps">
                    <div class="pub-step">
                        <div class="pub-step-num">1</div>
                        <span>Ouvrez l'appareil photo</span>
                    </div>
                    <div class="pub-step">
                        <div class="pub-step-num">2</div>
                        <span>Pointez le QR code</span>
                    </div>
                    <div class="pub-step">
                        <div class="pub-step-num">3</div>
                        <span>Accédez à la fiche</span>
                    </div>
                </div>
            </div>
            <div class="pub-scanner-visual">
                <div class="pub-scanner-frame">
                    <div class="pub-scanner-corners">
                        <span></span><span></span><span></span><span></span>
                    </div>
                    <i class="fa-solid fa-qrcode pub-scanner-icon"></i>
                    <div class="pub-scanner-line"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     FOOTER
══════════════════════════════════════ -->
<footer class="pub-footer">
    <div class="pub-container">
        <div class="pub-footer-inner">
            <div class="pub-footer-brand">
                <i class="fa-solid fa-book-open"></i>
                <span><?= APP_NAME ?></span>
            </div>
            <p class="pub-footer-copy">
                Catalogue numérique des œuvres littéraires — Accès libre par QR code
            </p>
            <div class="pub-footer-links">
                <a href="<?= BASE_URL ?>?route=auth/login">Espace membre</a>
                <a href="<?= BASE_URL ?>?route=auth/register">S'inscrire</a>
            </div>
        </div>
    </div>
</footer>

<script>
// ── Navbar scroll effect ──
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
});

// ── Hamburger mobile ──
const hamburger   = document.getElementById('hamburger');
const mobileMenu  = document.getElementById('mobileMenu');
hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('open');
    mobileMenu.classList.toggle('open');
});

// Fermer au clic sur un lien
mobileMenu.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => {
        hamburger.classList.remove('open');
        mobileMenu.classList.remove('open');
    });
});

// ── Scroll reveal ──
const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) e.target.classList.add('visible');
    });
}, { threshold: 0.1 });

document.querySelectorAll('.pub-book-card, .pub-scanner-card').forEach(el => {
    observer.observe(el);
});

// ── Smooth scroll pour les ancres ──
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        e.preventDefault();
        const target = document.querySelector(a.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});
</script>

</body>
</html>
