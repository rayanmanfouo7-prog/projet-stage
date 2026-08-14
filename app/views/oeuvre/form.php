<?php
$activeRoute = ($mode === 'ajouter') ? 'oeuvre-ajouter' : 'oeuvres';
$pageTitle   = ($mode === 'ajouter') ? 'Ajouter une œuvre' : 'Modifier l\'œuvre';
$actionUrl   = BASE_URL . ($mode === 'ajouter' ? '?route=oeuvre/ajouter' : '?route=oeuvre/modifier');
$v = [
    'id'          => $oeuvre['OEUVRE_LITTTERAIRE']   ?? '',
    'titre'       => $oeuvre['TITRE_OEUVRE']          ?? '',
    'auteur'      => $oeuvre['AUTEUR_OEUVRE']         ?? '',
    'categorie'   => $oeuvre['ID_CATEGORIE']          ?? '',
    'biblio'      => $oeuvre['ID_BIBLIOTECAIRE']      ?? '',
    'parution'    => $oeuvre['DATE_DE_PUBLICATION']   ?? '',
    'resume'      => $oeuvre['RESUME']                ?? '',
    'description' => $oeuvre['DESCRIPTION']           ?? '',
    'autres'      => $oeuvre['AUTRES_OEUVRES']        ?? '',
    'image'       => $oeuvre['IMAGE_OEUVRE']          ?? '',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/form-oeuvre.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<main class="main-content">
    <?php require_once __DIR__ . '/../layouts/topbar.php'; ?>

    <div class="content">

        <!-- Breadcrumb -->
        <div class="breadcrumb fade-in">
            <a href="<?= BASE_URL ?>?route=oeuvre/liste">
                <i class="fa-solid fa-book"></i> Œuvres
            </a>
            <i class="fa-solid fa-chevron-right bc-sep"></i>
            <span><?= $pageTitle ?></span>
        </div>

        <!-- Erreurs -->
        <?php if (!empty($errors)): ?>
        <div class="of-errors fade-in">
            <i class="fa-solid fa-circle-exclamation of-errors-icon"></i>
            <div>
                <p class="of-errors-title">Veuillez corriger les erreurs suivantes</p>
                <ul>
                    <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <!-- Layout 2 colonnes : formulaire + panneau prévisualisation -->
        <form method="POST" action="<?= $actionUrl ?>"
              enctype="multipart/form-data" novalidate id="oeuvreForm">

            <?php if ($mode === 'modifier'): ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars($v['id']) ?>">
            <?php endif; ?>

            <div class="of-layout">

                <!-- ══════════════════════════════════
                     COLONNE GAUCHE — Formulaire
                ══════════════════════════════════ -->
                <div class="of-form-col">

                    <!-- ── Section 1 : Identité ── -->
                    <div class="of-section fade-in">
                        <div class="of-section-head">
                            <span class="of-step-num">1</span>
                            <div>
                                <h2 class="of-section-title">Identité de l'œuvre</h2>
                                <p class="of-section-sub">Informations principales</p>
                            </div>
                        </div>

                        <div class="of-fields">
                            <!-- Titre -->
                            <div class="of-field of-field-full">
                                <label for="TITRE_OEUVRE">
                                    Titre <span class="of-req">*</span>
                                </label>
                                <div class="of-input-wrap">
                                    <i class="fa-solid fa-heading of-icon"></i>
                                    <input type="text" id="TITRE_OEUVRE" name="TITRE_OEUVRE"
                                           placeholder="Ex : Le Comte de Monte-Cristo"
                                           value="<?= htmlspecialchars($v['titre']) ?>"
                                           class="of-input" required autocomplete="off"
                                           data-preview="titre">
                                </div>
                            </div>

                            <!-- Auteur + Année -->
                            <div class="of-field">
                                <label for="AUTEUR_OEUVRE">
                                    Auteur <span class="of-req">*</span>
                                </label>
                                <div class="of-input-wrap">
                                    <i class="fa-solid fa-feather-pointed of-icon"></i>
                                    <input type="text" id="AUTEUR_OEUVRE" name="AUTEUR_OEUVRE"
                                           placeholder="Ex : Alexandre Dumas"
                                           value="<?= htmlspecialchars($v['auteur']) ?>"
                                           class="of-input" required
                                           data-preview="auteur">
                                </div>
                            </div>

                            <div class="of-field">
                                <label for="DATE_DE_PUBLICATION">Année de publication</label>
                                <div class="of-input-wrap">
                                    <i class="fa-solid fa-calendar of-icon"></i>
                                    <input type="number" id="DATE_DE_PUBLICATION"
                                           name="DATE_DE_PUBLICATION"
                                           min="0" max="2026" placeholder="Ex : 1844"
                                           value="<?= htmlspecialchars($v['parution']) ?>"
                                           class="of-input"
                                           data-preview="annee">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── Section 2 : Classification ── -->
                    <div class="of-section fade-in" style="animation-delay:.06s">
                        <div class="of-section-head">
                            <span class="of-step-num">2</span>
                            <div>
                                <h2 class="of-section-title">Classification</h2>
                                <p class="of-section-sub">Catégorie et responsable</p>
                            </div>
                        </div>

                        <div class="of-fields">
                            <!-- Catégorie -->
                            <div class="of-field">
                                <label for="ID_CATEGORIE">
                                    Catégorie <span class="of-req">*</span>
                                </label>
                                <div class="of-input-wrap of-select-wrap">
                                    <i class="fa-solid fa-tags of-icon"></i>
                                    <select id="ID_CATEGORIE" name="ID_CATEGORIE"
                                            class="of-input of-select" required
                                            data-preview="categorie">
                                        <option value="">— Sélectionner —</option>
                                        <?php foreach ($categories as $cat): ?>
                                        <option value="<?= htmlspecialchars($cat['ID_CATEGORIE']) ?>"
                                            <?= ($v['categorie'] === $cat['ID_CATEGORIE']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['NOM_CATEGORIE']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <i class="fa-solid fa-chevron-down of-select-arrow"></i>
                                </div>
                            </div>

                            <!-- Bibliothécaire -->
                            <div class="of-field">
                                <label for="ID_BIBLIOTECAIRE">Bibliothécaire responsable</label>
                                <div class="of-input-wrap of-select-wrap">
                                    <i class="fa-solid fa-user-tie of-icon"></i>
                                    <select id="ID_BIBLIOTECAIRE" name="ID_BIBLIOTECAIRE"
                                            class="of-input of-select">
                                        <option value="">— Aucun —</option>
                                        <?php foreach ($bibliotecaires as $b): ?>
                                        <option value="<?= htmlspecialchars($b['ID_BIBLIOTECAIRE']) ?>"
                                            <?= ($v['biblio'] === $b['ID_BIBLIOTECAIRE']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($b['NOM'].' '.$b['PRENOM']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <i class="fa-solid fa-chevron-down of-select-arrow"></i>
                                </div>
                            </div>

                            <!-- Thèmes -->
                            <div class="of-field of-field-full">
                                <label for="DESCRIPTION">
                                    Thèmes principaux
                                    <span class="of-hint">séparés par des virgules</span>
                                </label>
                                <div class="of-input-wrap">
                                    <i class="fa-solid fa-hashtag of-icon"></i>
                                    <input type="text" id="DESCRIPTION" name="DESCRIPTION"
                                           placeholder="Ex : Vengeance, Justice, Amour"
                                           value="<?= htmlspecialchars($v['description']) ?>"
                                           class="of-input"
                                           data-preview="themes">
                                </div>
                                <!-- Tags visuels générés dynamiquement -->
                                <div class="of-tags" id="themeTags"></div>
                            </div>
                        </div>
                    </div>

                    <!-- ── Section 3 : Contenu littéraire ── -->
                    <div class="of-section fade-in" style="animation-delay:.12s">
                        <div class="of-section-head">
                            <span class="of-step-num">3</span>
                            <div>
                                <h2 class="of-section-title">Contenu littéraire</h2>
                                <p class="of-section-sub">Résumé et bibliographie</p>
                            </div>
                        </div>

                        <div class="of-fields">
                            <!-- Résumé -->
                            <div class="of-field of-field-full">
                                <label for="RESUME">
                                    Résumé
                                    <span class="of-char-count" id="resumeCount">0 / 1000</span>
                                </label>
                                <textarea id="RESUME" name="RESUME"
                                          class="of-input of-textarea"
                                          rows="5" maxlength="1000"
                                          placeholder="Écrivez un résumé captivant de l'œuvre..."
                                          data-preview="resume"><?= htmlspecialchars($v['resume']) ?></textarea>
                            </div>

                            <!-- Autres œuvres -->
                            <div class="of-field of-field-full">
                                <label for="AUTRES_OEUVRES">Autres œuvres de l'auteur</label>
                                <textarea id="AUTRES_OEUVRES" name="AUTRES_OEUVRES"
                                          class="of-input of-textarea of-textarea-sm"
                                          rows="3"
                                          placeholder="Ex : Les Trois Mousquetaires, La Reine Margot..."><?= htmlspecialchars($v['autres']) ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- ── Section 4 : Image de couverture ── -->
                    <div class="of-section fade-in" style="animation-delay:.18s">
                        <div class="of-section-head">
                            <span class="of-step-num">4</span>
                            <div>
                                <h2 class="of-section-title">Image de couverture</h2>
                                <p class="of-section-sub">JPG, PNG ou WebP — max 2 Mo</p>
                            </div>
                        </div>

                        <div class="of-fields">
                            <div class="of-field of-field-full">
                                <div class="of-upload-zone" id="uploadZone">
                                    <?php if ($v['image']): ?>
                                    <img src="<?= BASE_URL . htmlspecialchars($v['image']) ?>"
                                         alt="Couverture actuelle"
                                         class="of-upload-preview" id="uploadPreview">
                                    <div class="of-upload-overlay">
                                        <i class="fa-solid fa-arrow-up-from-bracket"></i>
                                        <span>Changer l'image</span>
                                    </div>
                                    <?php else: ?>
                                    <div class="of-upload-placeholder" id="uploadPlaceholder">
                                        <i class="fa-solid fa-image"></i>
                                        <p>Glissez une image ici</p>
                                        <span>ou cliquez pour parcourir</span>
                                    </div>
                                    <img src="" alt="" class="of-upload-preview"
                                         id="uploadPreview" style="display:none">
                                    <?php endif; ?>
                                    <input type="file" id="IMAGE_OEUVRE" name="IMAGE_OEUVRE"
                                           accept="image/jpeg,image/png,image/webp"
                                           class="of-upload-input">
                                </div>
                                <p class="of-upload-info" id="uploadInfo">
                                    <?= $v['image'] ? 'Image actuelle — déposer une nouvelle pour remplacer' : 'Aucune image sélectionnée' ?>
                                </p>
                            </div>
                        </div>
                    </div>

                </div><!-- /.of-form-col -->

                <!-- ══════════════════════════════════
                     COLONNE DROITE — Prévisualisation
                ══════════════════════════════════ -->
                <div class="of-preview-col">
                    <div class="of-preview-sticky">

                        <!-- Aperçu de la fiche -->
                        <div class="of-preview-card fade-in" style="animation-delay:.24s">
                            <div class="of-preview-head">
                                <i class="fa-solid fa-eye"></i>
                                <span>Aperçu de la fiche</span>
                            </div>

                            <div class="of-preview-book">

                                <!-- Couverture simulée -->
                                <div class="of-book-cover" id="previewCover">
                                    <div class="of-book-spine"></div>
                                    <div class="of-book-front">
                                        <img src="" alt="" id="previewCoverImg"
                                             style="display:none;width:100%;height:100%;object-fit:cover;border-radius:0 6px 6px 0;">
                                        <div class="of-book-front-placeholder" id="previewCoverPlaceholder">
                                            <i class="fa-solid fa-book-open"></i>
                                        </div>
                                    </div>
                                </div>

                                <!-- Infos -->
                                <div class="of-preview-info">
                                    <h3 class="of-preview-titre" id="previewTitre">
                                        <?= $v['titre'] ?: 'Titre de l\'œuvre' ?>
                                    </h3>
                                    <p class="of-preview-auteur" id="previewAuteur">
                                        <?= $v['auteur'] ? 'par '.$v['auteur'] : 'Auteur inconnu' ?>
                                    </p>
                                    <div class="of-preview-meta">
                                        <span class="of-preview-badge" id="previewCategorie">
                                            <?= $v['categorie'] ? htmlspecialchars($v['categorie']) : 'Catégorie' ?>
                                        </span>
                                        <span class="of-preview-annee" id="previewAnnee">
                                            <?= $v['parution'] ?: '—' ?>
                                        </span>
                                    </div>
                                    <div class="of-preview-themes" id="previewThemes">
                                        <?php if ($v['description']): ?>
                                            <?php foreach (explode(',', $v['description']) as $t): ?>
                                            <span class="of-theme-chip"><?= htmlspecialchars(trim($t)) ?></span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Résumé preview -->
                            <div class="of-preview-resume" id="previewResume">
                                <?= $v['resume'] ? nl2br(htmlspecialchars(mb_substr($v['resume'], 0, 200))) . (mb_strlen($v['resume']) > 200 ? '…' : '') : '<span class="of-preview-empty">Le résumé apparaîtra ici...</span>' ?>
                            </div>

                            <!-- QR preview -->
                            <div class="of-preview-qr">
                                <div class="of-qr-placeholder">
                                    <i class="fa-solid fa-qrcode"></i>
                                    <span>QR Code généré<br>automatiquement</span>
                                </div>
                            </div>
                        </div>

                        <!-- Progression du formulaire -->
                        <div class="of-progress-card fade-in" style="animation-delay:.3s">
                            <div class="of-progress-head">
                                <span>Complétion</span>
                                <span class="of-progress-pct" id="progressPct">0%</span>
                            </div>
                            <div class="of-progress-bar">
                                <div class="of-progress-fill" id="progressFill"></div>
                            </div>
                            <div class="of-progress-items">
                                <div class="of-prog-item" id="prog-titre">
                                    <i class="fa-solid fa-circle-check"></i> Titre
                                </div>
                                <div class="of-prog-item" id="prog-auteur">
                                    <i class="fa-solid fa-circle-check"></i> Auteur
                                </div>
                                <div class="of-prog-item" id="prog-categorie">
                                    <i class="fa-solid fa-circle-check"></i> Catégorie
                                </div>
                                <div class="of-prog-item" id="prog-resume">
                                    <i class="fa-solid fa-circle-check"></i> Résumé
                                </div>
                                <div class="of-prog-item" id="prog-image">
                                    <i class="fa-solid fa-circle-check"></i> Image
                                </div>
                            </div>
                        </div>

                    </div>
                </div><!-- /.of-preview-col -->

            </div><!-- /.of-layout -->

            <!-- Barre d'actions fixe en bas -->
            <div class="of-actions-bar fade-in" style="animation-delay:.35s">
                <a href="<?= BASE_URL ?>?route=oeuvre/liste" class="btn btn-ghost">
                    <i class="fa-solid fa-arrow-left"></i> Annuler
                </a>
                <div class="of-actions-right">
                    <span class="of-save-hint" id="saveHint"></span>
                    <button type="submit" class="btn btn-primary of-btn-submit" id="submitBtn">
                        <i class="fa-solid <?= $mode === 'ajouter' ? 'fa-plus' : 'fa-floppy-disk' ?>"></i>
                        <?= $mode === 'ajouter' ? 'Enregistrer l\'œuvre' : 'Sauvegarder les modifications' ?>
                    </button>
                </div>
            </div>

        </form>

    </div>
</main>

<script>
document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});

// ── Données initiales pour la prévisualisation ──
const catLabels = {};
<?php foreach ($categories as $cat): ?>
catLabels[<?= json_encode($cat['ID_CATEGORIE']) ?>] = <?= json_encode($cat['NOM_CATEGORIE']) ?>;
<?php endforeach; ?>

// ── Prévisualisation en temps réel ──
function updatePreview(field, value) {
    switch(field) {
        case 'titre':
            const el = document.getElementById('previewTitre');
            el.textContent = value || "Titre de l'œuvre";
            el.style.opacity = value ? '1' : '0.35';
            break;
        case 'auteur':
            const ae = document.getElementById('previewAuteur');
            ae.textContent = value ? 'par ' + value : 'Auteur inconnu';
            ae.style.opacity = value ? '1' : '0.35';
            break;
        case 'annee':
            document.getElementById('previewAnnee').textContent = value || '—';
            break;
        case 'categorie':
            const label = catLabels[value] || (value ? value : 'Catégorie');
            document.getElementById('previewCategorie').textContent = label;
            break;
        case 'themes':
            const container = document.getElementById('previewThemes');
            const tagsEl    = document.getElementById('themeTags');
            if (!value.trim()) { container.innerHTML = ''; tagsEl.innerHTML = ''; return; }
            const tags = value.split(',').map(t => t.trim()).filter(Boolean);
            container.innerHTML = tags.map(t =>
                `<span class="of-theme-chip">${t}</span>`).join('');
            tagsEl.innerHTML = tags.map(t =>
                `<span class="of-tag">${t} <i class="fa-solid fa-xmark"></i></span>`).join('');
            break;
        case 'resume':
            const rEl = document.getElementById('previewResume');
            if (!value.trim()) {
                rEl.innerHTML = '<span class="of-preview-empty">Le résumé apparaîtra ici...</span>';
            } else {
                const short = value.length > 200 ? value.substring(0, 200) + '…' : value;
                rEl.textContent = short;
            }
            break;
    }
}

// Lier les champs avec data-preview
document.querySelectorAll('[data-preview]').forEach(input => {
    const key = input.dataset.preview;
    updatePreview(key, input.value);
    input.addEventListener('input', () => updatePreview(key, input.value));
    input.addEventListener('change', () => updatePreview(key, input.value));
});

// ── Compteur de caractères résumé ──
const resumeInput = document.getElementById('RESUME');
const resumeCount = document.getElementById('resumeCount');
function updateCount() {
    const n = resumeInput.value.length;
    resumeCount.textContent = `${n} / 1000`;
    resumeCount.style.color = n > 900 ? '#e05656' : n > 700 ? '#e0a84a' : '';
}
resumeInput.addEventListener('input', updateCount);
updateCount();

// ── Upload image drag & drop ──
const uploadZone  = document.getElementById('uploadZone');
const uploadInput = document.getElementById('IMAGE_OEUVRE');
const uploadPreview   = document.getElementById('uploadPreview');
const uploadPlaceholder = document.getElementById('uploadPlaceholder');
const uploadInfo  = document.getElementById('uploadInfo');
const previewCoverImg = document.getElementById('previewCoverImg');
const previewCoverPh  = document.getElementById('previewCoverPlaceholder');

function handleFile(file) {
    if (!file || !file.type.startsWith('image/')) return;
    if (file.size > 2 * 1024 * 1024) {
        uploadInfo.textContent = '⚠ Fichier trop lourd (max 2 Mo)';
        uploadInfo.style.color = '#e05656';
        return;
    }
    const reader = new FileReader();
    reader.onload = e => {
        uploadPreview.src = e.target.result;
        uploadPreview.style.display = 'block';
        if (uploadPlaceholder) uploadPlaceholder.style.display = 'none';
        previewCoverImg.src = e.target.result;
        previewCoverImg.style.display = 'block';
        previewCoverPh.style.display  = 'none';
        uploadInfo.textContent = file.name + ' (' + (file.size/1024).toFixed(0) + ' Ko)';
        uploadInfo.style.color = '';
        updateProgress();
    };
    reader.readAsDataURL(file);
}

uploadZone.addEventListener('click', () => uploadInput.click());
uploadInput.addEventListener('change', () => handleFile(uploadInput.files[0]));

uploadZone.addEventListener('dragover', e => {
    e.preventDefault();
    uploadZone.classList.add('of-upload-drag');
});
uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('of-upload-drag'));
uploadZone.addEventListener('drop', e => {
    e.preventDefault();
    uploadZone.classList.remove('of-upload-drag');
    handleFile(e.dataTransfer.files[0]);
});

// ── Barre de progression / complétion ──
const fields = {
    'TITRE_OEUVRE': 'prog-titre',
    'AUTEUR_OEUVRE': 'prog-auteur',
    'ID_CATEGORIE': 'prog-categorie',
    'RESUME': 'prog-resume',
};
const imgProg = 'prog-image';

function updateProgress() {
    let done = 0;
    const total = Object.keys(fields).length + 1; // +1 pour image

    Object.entries(fields).forEach(([name, id]) => {
        const el  = document.querySelector(`[name="${name}"]`);
        const ok  = el && el.value.trim() !== '';
        const dot = document.getElementById(id);
        dot.classList.toggle('done', ok);
        if (ok) done++;
    });

    const imgOk = uploadInput.files.length > 0 || <?= $v['image'] ? 'true' : 'false' ?>;
    document.getElementById(imgProg).classList.toggle('done', imgOk);
    if (imgOk) done++;

    const pct = Math.round((done / total) * 100);
    document.getElementById('progressFill').style.width = pct + '%';
    document.getElementById('progressPct').textContent  = pct + '%';

    const hint = document.getElementById('saveHint');
    if (pct === 100) { hint.textContent = '✔ Prêt à enregistrer'; hint.style.color = '#4caf82'; }
    else if (pct >= 60) { hint.textContent = 'Presque complet'; hint.style.color = '#c8a45a'; }
    else { hint.textContent = ''; }
}

document.querySelectorAll('.of-input').forEach(el => {
    el.addEventListener('input', updateProgress);
    el.addEventListener('change', updateProgress);
});
updateProgress();

// ── Animation bouton submit ──
document.getElementById('oeuvreForm').addEventListener('submit', () => {
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enregistrement…';
    btn.disabled = true;
});
</script>

</body>
</html>
