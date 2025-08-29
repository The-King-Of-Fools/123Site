<div class="profile-container">
    <div class="profile-header">
        <img src="<?= base_url($user['avatar_path'] ?? 'assets/images/default-avatar.jpg') ?>" 
             class="avatar" alt="Аватар">
        <h1><?= htmlspecialchars($user['full_name']) ?></h1>
        <p>Ученик</p>
    </div>

    <div class="profile-sections">
        <div class="profile-card">
            <h2>Мои секции</h2>
            <?php if($enrollments): ?>
                <?php foreach($enrollments as $enrollment): ?>
                <div class="enrollment-item">
                    <h3><?= $enrollment['section_name'] ?></h3>
                    <p>Тренер: <?= $enrollment['coach_name'] ?? 'Не назначен' ?></p>
                    <p>Статус: <?= $status_texts[$enrollment['status']] ?? $enrollment['status'] ?></p>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Вы еще не записаны ни в одну секцию</p>
            <?php endif; ?>
        </div>

        <div class="profile-card">
            <h2>Личная информация</h2>
            <p><strong>Дата рождения:</strong> <?= $user['birth_date'] ?></p>
            <p><strong>Телефон:</strong> <?= $user['phone'] ?></p>
            <?php if($user['medical_info']): ?>
            <p><strong>Медицинская информация:</strong> <?= $user['medical_info'] ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
