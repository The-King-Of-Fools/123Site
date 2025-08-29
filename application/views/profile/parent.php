<div class="profile-container">
    <div class="profile-header">
        <img src="<?= base_url($user['avatar_path'] ?? 'assets/images/default-avatar.jpg') ?>" 
             class="avatar" alt="Аватар">
        <h1><?= htmlspecialchars($user['full_name']) ?></h1>
        <p>Родитель</p>
    </div>

    <div class="profile-sections">
        <?php if($children): ?>
        <div class="profile-card">
            <h2>Мои дети</h2>
            <?php foreach($children as $child): ?>
            <div class="child-item">
                <h3><?= $child['full_name'] ?></h3>
                <p>Дата рождения: <?= $child['birth_date'] ?></p>
                <a href="/profile/child/<?= $child['id'] ?>">Просмотреть профиль</a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="profile-card">
            <h2>Мои записи</h2>
            <!-- Аналогично студенческому профилю -->
        </div>
    </div>
</div>