<?= $this->include('templates/header') ?>

<h1>Наши секции</h1>

<div class="row">
    <?php foreach ($sections as $section): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><?= $section['name'] ?></h5>
                <p class="card-text">
                    <strong>Возраст:</strong> <?= $section['age_range'] ?><br>
                    <strong>Тренер:</strong> <?= $section['coach_name'] ?? 'Не назначен' ?>
                </p>
            </div>
            <div class="card-footer bg-white">
                <a href="/sections/<?= $section['id'] ?>" class="btn btn-primary">Подробнее</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?= $this->include('templates/footer') ?>