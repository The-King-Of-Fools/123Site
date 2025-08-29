<?php $this->load->view('templates/header', ['title' => $section['name']]); ?>

<div class="container">
    <h1><?= htmlspecialchars($section['name']) ?></h1>
    
    <div class="section-details">
        <p><strong>Описание:</strong> <?= nl2br(htmlspecialchars($section['description'])) ?></p>
        <p><strong>Возрастная группа:</strong> <?= $section['age_range'] ?></p>
        <p><strong>Расписание:</strong> <?= $section['schedule'] ?></p>
        <p><strong>Тренер:</strong> <?= $section['coach_name'] ?? 'Не назначен' ?></p>
        <p><strong>Стоимость:</strong> <?= $section['price'] ? number_format($section['price'], 2) . ' руб./мес.' : 'Бесплатно' ?></p>
    </div>
    
    <div class="action-buttons" style="margin-top: 30px;">
        <?php if($this->session->userdata('logged_in')): ?>
            <form action="/sections/enroll/<?= $section['id'] ?>" method="post">
                <button type="submit" class="btn btn-primary">Записаться в секцию</button>
            </form>
        <?php else: ?>
            <p>Для записи в секцию необходимо <a href="/auth/login">войти в систему</a></p>
        <?php endif; ?>
        
        <a href="/sections" class="btn btn-secondary" style="margin-left: 15px;">← Назад к списку</a>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>