<?php
/** @var int $idExpe */
/** @var array|null $expe */
/** @var array $documents */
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
                            <button type="submit" class="save-button">Importer</button>
                            <span class="import-hint">20 Mo maximum par fichier — tous types acceptés.</span>
                        </form>
                    </div>
                <?php endif; ?>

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
                <?php else: ?>
                    <p class="empty-state"><?= $canManage ? 'Aucun document importé pour le moment.' : 'Aucun document visible pour cette expérimentation.' ?></p>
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
