<?php
/** @var int $idExpe */
/** @var array|null $expe */
/** @var array $participants */

$currentPage = basename($_SERVER['PHP_SELF']);
$isParticipant = in_array('Participant', $_SESSION['roles'] ?? [], true);
?>

<div class="expe-page">
    <main id="main-content" class="home-main">
        <?php if ($expe): ?>
            <section class="section-experimentations">
                <h1><?= htmlspecialchars($expe['nomExpe']) ?></h1>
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
            </nav>

            <section class="participants-expe">
                <h2>Participants de l’expérimentation</h2>
                <?php if ($participants === []): ?>
                    <p class="empty-state">Aucun participant inscrit pour le moment.</p>
                <?php else: ?>
                    <table class="participants-table">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Email</th>
                                <th>Statut</th>
                                <th>Date d’inscription</th>
                                <th>Rétribution</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($participants as $p): ?>
                                <?php
                                $statut = $p['statutIncription'] ?? null;
                                if ($statut === 'Acceptée' || $statut === 'valide' || $statut === 'validée') {
                                    $statusClass = 'status--valide';
                                    $statusLabel = '✓ Participation validée';
                                } elseif ($statut === 'Refusée' || $statut === 'annule' || $statut === 'annulée') {
                                    $statusClass = 'status--annule';
                                    $statusLabel = '✕ Expérimentation annulée';
                                } else {
                                    $statusClass = 'status--attente';
                                    $statusLabel = '◷ En attente de réponse';
                                }
                                ?>
                                <tr class="participant-row">
                                    <td class="participant-name">
                                        <?= htmlspecialchars(($p['prenomUtilisateur'] ?? '') . ' ' . ($p['nomUtilisateur'] ?? '')) ?>
                                    </td>
                                    <td class="participant-email">
                                        <?= htmlspecialchars($p['emailUtilisateur'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td class="participant-status">
                                        <span class="status <?= $statusClass ?>"><?= $statusLabel ?></span>
                                    </td>
                                    <td class="participant-date">
                                        <?= htmlspecialchars($p['dateInscription'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td class="participant-retribution">
                                        <?= htmlspecialchars($p['valeurRetribution'] ?? 0, ENT_QUOTES, 'UTF-8') ?> €
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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
