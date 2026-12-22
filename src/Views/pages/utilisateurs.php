<main id="main-content" class="page-content">
    <h1><?= __t('admin.users') ?></h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th><?= __t('profile.name') ?></th>
                <th><?= __t('profile.firstname') ?></th>
                <th><?= __t('profile.email') ?></th>
                <th><?= __t('profile.roles') ?></th>
                <th><?= __t('status') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users ?? [] as $user): ?>
                <tr>
                    <td><?= (int) $user['idUtilisateur'] ?></td>
                    <td><?= htmlspecialchars($user['nomUtilisateur'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user['prenomUtilisateur'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user['emailUtilisateur'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user['roles'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user['statutCompte'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
