<main id="main-content" class="page-content">
    <div class="page-header">
        <div>
            <p class="eyebrow"><?= __t('expe.title') ?></p>
            <h1><?= __t('expe.title') ?></h1>
        </div>
        <div class="header-actions">
            <div class="new-button-group">
                <a class="new-button" href="/experimentations.php?new=1">
                  <span class="plus" aria-hidden="true">+</span>
                  <?= __t('expe.new') ?>
                </a>
                <?php if (!empty($modeles)): ?>
                <div class="new-button-dropdown">
                    <button type="button" class="new-button dropdown-toggle" aria-haspopup="true" aria-expanded="false" aria-label="<?= __t('expe.from_template') ?>">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 16l5 5 5-5M7 8l5-5 5 5"/></svg>
                    </button>
                    <div class="dropdown-menu" role="menu">
                        <a class="dropdown-item" role="menuitem" href="/experimentations.php?new=1">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 12h6M12 9v6"/></svg>
                            <?= __t('expe.from_scratch') ?>
                        </a>
                        <?php foreach ($modeles as $modele): ?>
                            <a class="dropdown-item" role="menuitem" href="/experimentations.php?new=1&template=<?= (int) $modele['idModele'] ?>">
                                <?= htmlspecialchars($modele['nomModele'], ENT_QUOTES, 'UTF-8') ?>
                                <?php if (!empty($modele['descModele'])): ?>
                                    <small><?= htmlspecialchars(mb_strimwidth($modele['descModele'], 0, 60, '…'), ENT_QUOTES, 'UTF-8') ?></small>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <form class="search-form" action="/experimentations.php" method="get">
              <input class="search-input" type="search" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="<?= __t('expe.search_placeholder') ?>" aria-label="<?= __t('expe.search_placeholder') ?>">
              <button class="search-button" type="submit" aria-label="<?= __t('search') ?>">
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
        <section class="experiments-list" aria-label="<?= __t('expe.title') ?>">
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
                        <p class="experiment-description"><?= htmlspecialchars($experiment['descExpe'] ?? __t('expe.no_summary'), ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div class="card-actions">
                        <span class="status <?= $statusClass ?>"><?= htmlspecialchars($experiment['statutExpe'], ENT_QUOTES, 'UTF-8') ?></span>
                        <svg class="card-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </div>
                </a>
            <?php endforeach; ?>

            <?php if ($ownerId < 1): ?>
                <p class="list-empty"><?= __t('expe.login_required') ?></p>
            <?php elseif ($experimentations === []): ?>
                <p class="list-empty"><?= $search !== '' ? __t('expe.no_results') : __t('expe.no_experiments') ?></p>
            <?php endif; ?>
        </section>

        <aside class="detail-panel" aria-label="<?= __t('part.management') ?>">
            <?php if ($ownerId < 1): ?>
                <div class="empty-detail">
                    <span class="detail-mark" aria-hidden="true">S3</span>
                    <h2><?= __t('auth.login') ?></h2>
                    <p><?= __t('expe.login_required') ?></p>
                    <a class="primary-link" href="/signin.php"><?= __t('auth.login') ?></a>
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
                        <p class="eyebrow"><?= $isEditing ? __t('expe.title') . ' #' . (int) $selected['idExpe'] : __t('expe.new') ?></p>
                        <h2><?= $isEditing ? __t('expe.edit') : __t('expe.new') ?></h2>
                    </div>
                    <span class="detail-mark" aria-hidden="true">S3</span>
                </div>

                <div class="detail-tabs" aria-label="<?= __t('part.experiment_details') ?>">
                    <span><?= __t('part.global_view') ?></span>
                    <span><?= __t('part.statistical_view') ?></span>
                    <span class="active"><?= __t('part.management') ?></span>
                </div>

                <form class="experiment-form" action="/experimentations.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">
                    <?php if ($isEditing): ?>
                        <input type="hidden" name="idExpe" value="<?= (int) $selected['idExpe'] ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="field field-name">
                            <label for="nomExpe"><?= __t('expe.name') ?></label>
                            <input id="nomExpe" name="nomExpe" type="text" maxlength="100" required value="<?= htmlspecialchars($current['nomExpe'] ?? '', ENT_QUOTES, 'UTF-8') ?>" autocomplete="off">
                        </div>
                        <div class="field">
                            <label for="statutExpe"><?= __t('expe.status') ?></label>
                            <select id="statutExpe" name="statutExpe" required>
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= ($current['statutExpe'] ?? 'En cours') === $status ? 'selected' : '' ?>><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field field-description">
                            <label for="descExpe"><?= __t('expe.description') ?></label>
                            <textarea id="descExpe" name="descExpe" rows="6" placeholder="<?= __t('expe.description_placeholder') ?>"><?= htmlspecialchars($current['descExpe'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>
                        <div class="field field-dates">
                            <div class="field">
                                <label for="dateDebutExpe"><?= __t('expe.start_date') ?></label>
                                <input id="dateDebutExpe" name="dateDebutExpe" type="datetime-local" required value="<?= htmlspecialchars($startValue, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="field">
                                <label for="dateFinExpe"><?= __t('expe.end_date') ?></label>
                                <input id="dateFinExpe" name="dateFinExpe" type="datetime-local" required value="<?= htmlspecialchars($endValue, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="save-button" type="submit"><?= $isEditing ? __t('save') : __t('expe.new') ?></button>
                        <?php if ($isEditing): ?>
                            <button class="delete-button" type="submit" form="delete-experiment"><?= __t('expe.delete') ?></button>
                        <?php endif; ?>
                    </div>
                </form>

                <?php if ($isEditing): ?>
                    <form id="delete-experiment" class="delete-form" action="/experimentations.php" method="post" onsubmit="return confirm('<?= __t('expe.confirm_delete') ?>');">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="idExpe" value="<?= (int) $selected['idExpe'] ?>">
                        <p><?= __t('expe.delete_warning') ?></p>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-detail">
                    <span class="detail-mark" aria-hidden="true">S3</span>
                    <h2><?= __t('expe.no_selection') ?></h2>
                    <p><?= __t('expe.select_or_create') ?></p>
                    <a class="primary-link" href="/experimentations.php?new=1"><?= __t('expe.create_first') ?></a>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</main>
