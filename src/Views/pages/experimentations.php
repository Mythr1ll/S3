<main id="main-content" class="page-content">
    <div class="page-header">
        <div>
            <p class="eyebrow">ESPACE DE RECHERCHE</p>
            <h1>Mes expérimentations</h1>
        </div>
        <div class="header-actions">
            <a class="new-button" href="/experimentations.php?new=1">
              <span class="plus" aria-hidden="true">+</span>
              Nouvelle expérimentation
            </a>
            <form class="search-form" action="/experimentations.php" method="get">
              <input class="search-input" type="search" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher..." aria-label="Rechercher une expérimentation">
              <button class="search-button" type="submit" aria-label="Lancer la recherche">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16 16 4 4"/></svg>
              </button>
            </form>
        </div>
    </div>

    <?php if ($error !== ''): ?>
      <p class="feedback error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif ($notice !== ''): ?>
      <p class="feedback success" role="status"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <div class="content-grid">
        <section class="experiments-list" aria-label="Liste des expérimentations">
            <?php foreach ($experimentations as $experiment):
                $statusClass = match ($experiment['statutExpe']) {
                    'Terminée' => 'completed',
                    'Stoppée' => 'stopped',
                    default => 'in-progress',
                };
                $isSelected = !$creating && (int) $experiment['idExpe'] === $selectedId; ?>
                <a class="experiment-card<?= $isSelected ? ' selected' : '' ?>" href="/gestionExpe.php?idExpe=<?= (int) $experiment['idExpe'] ?>" aria-current="<?= $isSelected ? 'page' : 'false' ?>">
                    <div class="experiment-info">
                        <h2 class="experiment-name"><?= htmlspecialchars($experiment['nomExpe'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="experiment-description"><?= htmlspecialchars($experiment['descExpe'] ?? 'Aucun résumé renseigné.', ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div class="card-actions">
                        <span class="status <?= $statusClass ?>"><?= htmlspecialchars($experiment['statutExpe'], ENT_QUOTES, 'UTF-8') ?></span>
                        <svg class="card-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </div>
                </a>
            <?php endforeach; ?>

            <?php if ($ownerId < 1): ?>
                <p class="list-empty">Connectez-vous pour accéder à vos expérimentations.</p>
            <?php elseif ($experimentations === []): ?>
                <p class="list-empty"><?= $search !== '' ? 'Aucun résultat pour cette recherche.' : 'Aucune expérimentation pour le moment.' ?></p>
            <?php endif; ?>
        </section>

        <aside class="detail-panel" aria-label="Gestion de l’expérimentation">
            <?php if ($ownerId < 1): ?>
                <div class="empty-detail">
                    <span class="detail-mark" aria-hidden="true">S3</span>
                    <h2>Connexion requise</h2>
                    <p>Connectez-vous pour créer ou modifier une expérimentation.</p>
                    <a class="primary-link" href="/signin.php">Se connecter</a>
                </div>
            <?php elseif ($creating || $selected !== null): ?>
                <?php
                $isEditing = !$creating && $selected !== null;
                $current = $formValues ?? $selected ?? [];
                $startValue = $current['dateDebutExpe'] ?? '';
                $endValue = $current['dateFinExpe'] ?? '';
                if ($formValues === null && $isEditing) {
                    $startValue = date('Y-m-d\TH:i', strtotime($startValue));
                    $endValue = date('Y-m-d\TH:i', strtotime($endValue));
                }
                ?>
                <div class="detail-heading">
                    <div>
                        <p class="eyebrow"><?= $isEditing ? 'EXPÉRIMENTATION #' . (int) $selected['idExpe'] : 'NOUVEAU PROJET' ?></p>
                        <h2><?= $isEditing ? 'Gestion de l’expérimentation' : 'Créer une expérimentation' ?></h2>
                    </div>
                    <span class="detail-mark" aria-hidden="true">S3</span>
                </div>

                <div class="detail-tabs" aria-label="Section active">
                    <span>Vue globale</span>
                    <span>Statistiques</span>
                    <span class="active">Gestion</span>
                </div>

                <form class="experiment-form" action="/experimentations.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">
                    <?php if ($isEditing): ?>
                        <input type="hidden" name="idExpe" value="<?= (int) $selected['idExpe'] ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="field field-name">
                            <label for="nomExpe">Nom</label>
                            <input id="nomExpe" name="nomExpe" type="text" maxlength="100" required value="<?= htmlspecialchars($current['nomExpe'] ?? '', ENT_QUOTES, 'UTF-8') ?>" autocomplete="off">
                        </div>
                        <div class="field">
                            <label for="statutExpe">Statut</label>
                            <select id="statutExpe" name="statutExpe" required>
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= ($current['statutExpe'] ?? 'En cours') === $status ? 'selected' : '' ?>><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field field-description">
                            <label for="descExpe">Résumé</label>
                            <textarea id="descExpe" name="descExpe" rows="6" placeholder="Décrivez brièvement l’expérimentation..."><?= htmlspecialchars($current['descExpe'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>
                        <div class="field field-dates">
                            <div class="field">
                                <label for="dateDebutExpe">Début</label>
                                <input id="dateDebutExpe" name="dateDebutExpe" type="datetime-local" required value="<?= htmlspecialchars($startValue, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="field">
                                <label for="dateFinExpe">Fin</label>
                                <input id="dateFinExpe" name="dateFinExpe" type="datetime-local" required value="<?= htmlspecialchars($endValue, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="save-button" type="submit"><?= $isEditing ? 'Enregistrer' : 'Créer l’expérimentation' ?></button>
                        <?php if ($isEditing): ?>
                            <button class="delete-button" type="submit" form="delete-experiment">Supprimer l’expérimentation</button>
                        <?php endif; ?>
                    </div>
                </form>

                <?php if ($isEditing): ?>
                    <form id="delete-experiment" class="delete-form" action="/experimentations.php" method="post" onsubmit="return confirm('Supprimer cette expérimentation ainsi que ses créneaux, inscriptions et données associées ? Cette action est définitive.');">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="idExpe" value="<?= (int) $selected['idExpe'] ?>">
                        <p>La suppression efface également les créneaux et les données qui en dépendent.</p>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-detail">
                    <span class="detail-mark" aria-hidden="true">S3</span>
                    <h2>Aucune expérimentation sélectionnée</h2>
                    <p>Choisissez une expérimentation dans la liste ou créez-en une nouvelle.</p>
                    <a class="primary-link" href="/experimentations.php?new=1">Créer une expérimentation</a>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</main>
