<main class="expe-page">
    <div class="expe-top">
        <h1>Mes expérimentations</h1>
        <div class="expe-actions">
            <a class="btn-new" href="/experimentations.php?new=1">+ Nouvelle expérimentation</a>
            <form action="/experimentations.php" method="get">
                <input class="expe-search" type="search" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher..." aria-label="Rechercher une expérimentation">
            </form>
        </div>
    </div>

    <?php if ($error !== ''): ?>
        <p class="form-errors" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif ($notice !== ''): ?>
        <p class="form-success" role="status"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <div class="expe-layout">
        <section class="expe-list" aria-label="Liste des expérimentations">
            <?php foreach ($experimentations as $experiment):
                $statusClass = match ($experiment['statutExpe']) {
                    'Terminée' => 'terminee',
                    'Stoppée' => 'stoppee',
                    default => 'en-cours',
                };
                $isSelected = !$creating && (int) $experiment['idExpe'] === $selectedId; ?>
                <a class="card-link expe-card<?= $isSelected ? ' is-selected' : '' ?>" href="/experimentations.php?id=<?= (int) $experiment['idExpe'] ?>" aria-current="<?= $isSelected ? 'page' : 'false' ?>">
                    <div class="expe-card-text">
                        <span class="expe-card-name"><?= htmlspecialchars($experiment['nomExpe'], ENT_QUOTES, 'UTF-8') ?></span>
                        <p><?= htmlspecialchars($experiment['descExpe'] ?? 'Aucun résumé renseigné.', ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div class="expe-card-side">
                        <span class="status status--<?= $statusClass ?>"><?= htmlspecialchars($experiment['statutExpe'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </a>
            <?php endforeach; ?>

            <?php if ($ownerId < 1): ?>
                <p class="empty-state">Connectez-vous pour accéder à vos expérimentations.</p>
            <?php elseif ($experimentations === []): ?>
                <p class="empty-state"><?= $search !== '' ? 'Aucun résultat pour cette recherche.' : 'Aucune expérimentation pour le moment.' ?></p>
            <?php endif; ?>
        </section>

        <aside class="gestion-expe" aria-label="Gestion de l’expérimentation">
            <?php if ($ownerId < 1): ?>
                <h2>Connexion requise</h2>
                <p class="vueExpe-empty">Connectez-vous pour créer ou modifier une expérimentation.</p>
                <a class="save-button" href="/signin.php">Se connecter</a>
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
                <h2><?= $isEditing ? 'Expérimentation #' . (int) $selected['idExpe'] : 'Créer une expérimentation' ?></h2>

                <div class="vueExpe-tabs" aria-label="Section active">
                    <button type="button" disabled>Vue globale</button>
                    <button type="button" disabled>Statistiques</button>
                    <button type="button" class="active">Gestion</button>
                </div>

                <form action="/experimentations.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">
                    <?php if ($isEditing): ?>
                        <input type="hidden" name="idExpe" value="<?= (int) $selected['idExpe'] ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="field">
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
                        <div class="field field--full">
                            <label for="descExpe">Résumé</label>
                            <textarea id="descExpe" name="descExpe" rows="6" placeholder="Décrivez brièvement l’expérimentation..."><?= htmlspecialchars($current['descExpe'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>
                        <div class="field">
                            <label for="dateDebutExpe">Début</label>
                            <input id="dateDebutExpe" name="dateDebutExpe" type="datetime-local" required value="<?= htmlspecialchars($startValue, ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="field">
                            <label for="dateFinExpe">Fin</label>
                            <input id="dateFinExpe" name="dateFinExpe" type="datetime-local" required value="<?= htmlspecialchars($endValue, ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="save-button" type="submit"><?= $isEditing ? 'Enregistrer' : 'Créer l’expérimentation' ?></button>
                        <?php if ($isEditing): ?>
                            <button class="delete-button" type="submit" form="delete-experiment">Supprimer</button>
                        <?php endif; ?>
                    </div>
                </form>

                <?php if ($isEditing): ?>
                    <form id="delete-experiment" action="/experimentations.php" method="post" onsubmit="return confirm('Supprimer cette expérimentation ainsi que ses créneaux, inscriptions et données associées ? Cette action est définitive.');">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="idExpe" value="<?= (int) $selected['idExpe'] ?>">
                        <p class="vueExpe-empty">La suppression efface également les créneaux et les données qui en dépendent.</p>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <h2>Aucune expérimentation sélectionnée</h2>
                <p class="vueExpe-empty">Choisissez une expérimentation dans la liste ou créez-en une nouvelle.</p>
                <a class="save-button" href="/experimentations.php?new=1">Créer une expérimentation</a>
            <?php endif; ?>
        </aside>
    </div>
</main>