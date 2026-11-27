<?php
/** @var int $idExpe */
/** @var array|null $expe */
/** @var array $documents */
/** @var array $dossiers */
/** @var array $dossierPath */
/** @var int|null $idDossier */
/** @var array $allTags */
/** @var int|null $idTag */
/** @var int $userId */
/** @var array $roles */
/** @var bool $isAdmin */
/** @var bool $isTeacher */
/** @var bool $isParticipant */
/** @var bool $canManage */
/** @var bool $isOwner */
/** @var bool $isInscrit */
/** @var string $csrfToken */
/** @var string $error */
/** @var string $notice */

if (!function_exists('tailleLisible')) {
    function tailleLisible(int $octets): string {
        if ($octets >= 1048576) {
            return round($octets / 1048576, 1) . ' Mo';
        }
        if ($octets >= 1024) {
            return round($octets / 1024, 1) . ' Ko';
        }
        return $octets . ' o';
    }
}

if (!function_exists('iconeDocument')) {
    function iconeDocument(string $mime): string {
        if (str_starts_with($mime, 'image/')) {
            return '🖼️';
        }
        if ($mime === 'application/pdf') {
            return '📄';
        }
        if (str_contains($mime, 'word') || str_contains($mime, 'document')) {
            return '📘';
        }
        if (str_contains($mime, 'excel') || str_contains($mime, 'spreadsheet')) {
            return '📗';
        }
        if (str_contains($mime, 'powerpoint') || str_contains($mime, 'presentation')) {
            return '📙';
        }
        if (str_contains($mime, 'text')) {
            return '📝';
        }
        if (str_contains($mime, 'zip') || str_contains($mime, 'compressed')) {
            return '🗜️';
        }
        if (str_contains($mime, 'video')) {
            return '🎬';
        }
        if (str_contains($mime, 'audio')) {
            return '🎵';
        }
        return '📎';
    }
}

$currentPage = basename($_SERVER['PHP_SELF']);

// Dossiers directs du dossier courant (ou racine)
$dossiersEnfants = [];
foreach ($dossiers as $d) {
    $parent = $d['idDossierParent'] ?? null;
    if ($idDossier === null && $parent === null) {
        $dossiersEnfants[] = $d;
    } elseif ($parent !== null && (int) $parent === $idDossier) {
        $dossiersEnfants[] = $d;
    }
}
?>
<div class="expe-page">
    <main id="main-content" class="home-main">
        <?php if ($expe): ?>
            <section class="section-experimentations">
                <h1><?= htmlspecialchars($expe['nomExpe']) ?></h1>
                <p><?= htmlspecialchars($expe['descExpe'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            </section>

            <nav class="vueExpe-tabs" aria-label="Navigation expérimentation">
                <form action="/vueExpeParticipant.php" method="post" class="inline-form">
                    <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                    <button type="submit" class="<?= $currentPage === 'vueExpeParticipant.php' ? 'active' : '' ?>">
                        Vue globale
                    </button>
                </form>

                <form action="/vueStatsParticipant.php" method="post" class="inline-form">
                    <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                    <button type="submit" class="<?= $currentPage === 'vueStatsParticipant.php' ? 'active' : '' ?>">
                        Vue Statistique
                    </button>
                </form>

                <?php if (!$isParticipant): ?>
                    <form action="/gestionExpe.php" method="post" class="inline-form">
                        <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                        <button type="submit" class="<?= $currentPage === 'gestionExpe.php' ? 'active' : '' ?>">
                            Gestion de l'expérimentation
                        </button>
                    </form>

                    <form action="/participantsExpe.php" method="post" class="inline-form">
                        <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                        <button type="submit" class="<?= $currentPage === 'participantsExpe.php' ? 'active' : '' ?>">
                            Participants
                        </button>
                    </form>
                <?php endif; ?>

                <form action="/documents.php" method="get" class="inline-form">
                    <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                    <button type="submit" class="active">
                        Documents
                    </button>
                </form>
            </nav>

            <?php if ($error !== ''): ?>
                <p class="feedback error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php elseif ($notice !== ''): ?>
                <p class="feedback success" role="status"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <!-- Fil d'Ariane des dossiers -->
            <section class="documents-breadcrumb">
                <?php if ($idDossier !== null): ?>
                    <form action="/documents.php" method="get" class="inline-form">
                        <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                        <button type="submit" class="button-outline">↑ Dossier parent</button>
                    </form>
                <?php endif; ?>
                <span class="breadcrumb-path">
                    <?php foreach ($dossierPath as $i => $d): ?>
                        <?php if ($i > 0): ?> › <?php endif; ?>
                        <?php if ($i < count($dossierPath) - 1): ?>
                            <a href="/documents.php?idExpe=<?= (int) $idExpe ?>&amp;idDossier=<?= (int) $d['idDossier'] ?>">
                                <?= htmlspecialchars($d['nomDossier'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        <?php else: ?>
                            <strong><?= htmlspecialchars($d['nomDossier'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if (empty($dossierPath)): ?>
                        <em>Racine</em>
                    <?php endif; ?>
                </span>
            </section>

            <section class="documents">
                <h2>Documents de l’expérimentation</h2>

                <?php if ($canManage): ?>
                    <div class="documents-import">
                        <form action="/documents.php" method="post" enctype="multipart/form-data" class="import-form">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="action" value="upload">
                            <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                            <label class="import-label">
                                <input type="file" name="fichier" required>
                                Choisir un fichier
                            </label>
                            <label class="import-visibility">
                                <input type="checkbox" name="visiblePourParticipant" value="1" checked>
                                Visible pour les participants
                            </label>
                            <label class="import-tags">
                                Tags
                                <input type="text" name="tags" placeholder="tag1, tag2, ..."
                                       value="<?= htmlspecialchars($_POST['tags'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            </label>
                            <label class="import-dossier">
                                Dossier
                                <select name="idDossier">
                                    <option value="">Racine</option>
                                    <?php foreach ($dossiers as $d): ?>
                                        <option value="<?= (int) $d['idDossier'] ?>" <?= ($idDossier !== null && (int) $d['idDossier'] === $idDossier) ? 'selected' : '' ?>>
                                            <?= str_repeat('&nbsp;&nbsp;', max(0, substr_count($d['nomDossier'], ' '))) ?><?= htmlspecialchars($d['nomDossier'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <button type="submit" class="save-button">Importer</button>
                            <span class="import-hint">20 Mo maximum par fichier — tous types acceptés.</span>
                        </form>
                    </div>

                    <div class="documents-dossier-form">
                        <form action="/documents.php" method="post" class="import-form">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="action" value="createDossier">
                            <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                            <input type="hidden" name="idDossier" value="<?= $idDossier !== null ? (int) $idDossier : '' ?>">
                            <input type="text" name="nomDossier" placeholder="Nouveau dossier" required
                                   value="<?= htmlspecialchars($_POST['nomDossier'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" class="save-button">Créer le dossier</button>
                        </form>
                    </div>
                <?php endif; ?>

                <!-- Filtre par tag -->
                <?php if ($allTags !== []): ?>
                    <div class="documents-tags">
                        <span class="tag-label">Tags&nbsp;:</span>
                        <a href="/documents.php?idExpe=<?= (int) $idExpe ?><?= $idDossier !== null ? '&amp;idDossier=' . (int) $idDossier : '' ?><?= $idTag !== null ? '' : '&amp;idTag=' ?>" class="tag <?= $idTag === null ? 'tag-active' : '' ?>">Tous</a>
                        <?php foreach ($allTags as $tag): ?>
                            <a href="/documents.php?idExpe=<?= (int) $idExpe ?><?= $idDossier !== null ? '&amp;idDossier=' . (int) $idDossier : '' ?>&amp;idTag=<?= (int) $tag['idTag'] ?>"
                               class="tag <?= $idTag !== null && (int) $tag['idTag'] === $idTag ? 'tag-active' : '' ?>">
                                <?= htmlspecialchars($tag['nomTag'], ENT_QUOTES, 'UTF-8') ?>
                                <span class="tag-count">(<?= (int) $tag['nbDocs'] ?>)</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Sous-dossiers -->
                <?php if ($dossiersEnfants !== []): ?>
                    <div class="documents-dossiers">
                        <h3>Dossiers</h3>
                        <ul class="documents-tree">
                            <?php foreach ($dossiersEnfants as $d): ?>
                                <li class="document-item">
                                    <div class="document-preview">
                                        <span class="document-icone">📁</span>
                                        <a class="document-lien" href="/documents.php?idExpe=<?= (int) $idExpe ?>&amp;idDossier=<?= (int) $d['idDossier'] ?>">
                                            <?= htmlspecialchars($d['nomDossier'], ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </div>
                                    <?php if ($canManage): ?>
                                        <div class="document-actions">
                                            <form action="/documents.php" method="post" class="inline-form"
                                                onsubmit="return confirm('Supprimer ce dossier et son contenu ?');">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="action" value="deleteDossier">
                                                <input type="hidden" name="idDossierDel" value="<?= (int) $d['idDossier'] ?>">
                                                <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                                                <button type="submit" class="button-outline button-delete">Supprimer</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Documents -->
                <?php if ($documents !== []): ?>
                    <ul class="documents-tree">
                        <?php foreach ($documents as $document): ?>
                            <?php
                            $estAuteur     = (int) $document['idUtilisateur'] === $userId;
                            $peutSupprimer = $isAdmin || ($isTeacher && $isOwner && $estAuteur);
                            $peutMasquer   = $canManage;
                            $date          = date('d/m/Y H:i', strtotime($document['dateAjout']));
                            $uploader      = htmlspecialchars(($document['prenomUtilisateur'] ?? '') . ' ' . ($document['nomUtilisateur'] ?? ''), ENT_QUOTES, 'UTF-8');
                            $nom           = htmlspecialchars($document['nomDocument'], ENT_QUOTES, 'UTF-8');
                            $idDocument    = (int) $document['idDocument'];
                            $visible       = (int) $document['visiblePourParticipant'] === 1;
                            $documentTags  = $documentModel->tagsForDocument($idDocument);
                            ?>
                            <li class="document-item">
                                <div class="document-preview">
                                    <span class="document-icone"><?= iconeDocument($document['typeMime']) ?></span>
                                    <a class="document-lien" href="/documents.php?preview=1&id=<?= $idDocument ?>">
                                        <?= $nom ?>
                                    </a>
                                    <a class="document-telecharger" href="/documents.php?download=1&id=<?= $idDocument ?>" title="Télécharger">⬇️</a>
                                </div>
                                <div class="document-meta">
                                    <span class="document-taille"><?= tailleLisible((int) $document['tailleFichier']) ?></span>
                                    <span class="document-date"><?= $date ?></span>
                                    <span class="document-auteur"><?= $uploader ?></span>
                                    <span class="document-visibilite <?= $visible ? 'document-visible' : 'document-cache' ?>">
                                        <?= $visible ? 'Visible participants' : 'Masqué aux participants' ?>
                                    </span>
                                    <?php if ($documentTags !== []): ?>
                                        <span class="document-tags">
                                            <?php foreach ($documentTags as $t): ?>
                                                <a href="/documents.php?idExpe=<?= (int) $idExpe ?><?= $idDossier !== null ? '&amp;idDossier=' . (int) $idDossier : '' ?>&amp;idTag=<?= (int) $t['idTag'] ?>" class="tag tag-small">
                                                    <?= htmlspecialchars($t['nomTag'], ENT_QUOTES, 'UTF-8') ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="document-actions">
                                    <?php if ($peutMasquer): ?>
                                        <form action="/documents.php" method="post" class="inline-form">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="action" value="visibility">
                                            <input type="hidden" name="idDocument" value="<?= $idDocument ?>">
                                            <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                                            <button type="submit" name="visible" value="<?= $visible ? 0 : 1 ?>" class="button-outline">
                                                <?= $visible ? 'Masquer' : 'Afficher' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($peutSupprimer): ?>
                                        <form action="/documents.php" method="post" class="inline-form"
                                            onsubmit="return confirm('Supprimer ce document définitivement ?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="idDocument" value="<?= $idDocument ?>">
                                            <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                                            <button type="submit" class="button-outline button-delete">Supprimer</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php elseif ($dossiersEnfants === []): ?>
                    <p class="empty-state"><?= $canManage ? 'Aucun document ni dossier importé pour le moment.' : 'Aucun document visible pour cette expérimentation.' ?></p>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <section class="section-experimentations">
                <h1>Expérimentation n°<?= (int) $idExpe ?></h1>
            </section>
            <p class="empty-state">Expérimentation introuvable.</p>
        <?php endif; ?>
    </main>
</div>
