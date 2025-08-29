<?= $this->include('templates/header') ?>

<div class="row">
    <div class="col-md-8">
        <h1><?= $section['name'] ?></h1>
        <p><strong>Возрастная группа:</strong> <?= $section['age_range'] ?></p>
        <p><strong>Расписание:</strong> <?= $section['schedule'] ?></p>
        <p><strong>Стоимость:</strong> <?= number_format($section['price'], 2) ?> руб./мес.</p>
        
        <h3 class="mt-4">Описание</h3>
        <p><?= $section['description'] ?></p>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Тренер</h5>
                <?php if ($section['coach_name']): ?>
                    <h6><?= $section['coach_name'] ?></h6>
                    <p class="card-text"><?= $section['specialization'] ?></p>
                    <p><small>Контакты:<br>
                    Телефон: <?= $section['coach_phone'] ?><br>
                    Email: <?= $section['coach_email'] ?></small></p>
                <?php else: ?>
                    <p>Тренер не назначен</p>
                <?php endif; ?>
            </div>
        </div>
        <a href="/sections" class="btn btn-secondary mt-3">← Все секции</a>
    </div>
</div>

<?= $this->include('templates/footer') ?>