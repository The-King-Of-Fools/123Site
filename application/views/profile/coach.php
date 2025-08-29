<div class="profile-container">
    <div class="profile-header">
        <img src="<?= base_url($user['avatar_path'] ?? 'assets/images/default-avatar.jpg') ?>" 
             class="avatar" alt="Аватар">
        <h1><?= htmlspecialchars($user['full_name']) ?></h1>
        <p>Тренер</p>
    </div>

    <div class="profile-sections">
        <div class="profile-card">
            <h2>Профессиональная информация</h2>
            <p><strong>Специализация:</strong> <?= $user['specialization'] ?></p>
            <p><strong>Стаж:</strong> <?= $user['experience'] ?> лет</p>
            <p><strong>Образование:</strong> <?= $user['education'] ?></p>
        </div>

        <div class="profile-card">
            <h2>Мои секции</h2>
            <!-- Список секций тренера -->
        </div>

        <div class="profile-card">
            <h2>Расписание</h2>
            <p><?= nl2br($user['work_schedule']) ?></p>
        </div>
    </div>
</div>