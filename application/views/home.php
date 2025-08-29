<!-- Герой-баннер -->
<section class="hero-banner" style="
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?= base_url('assets/images/school-bg.jpg') ?>');
    background-size: cover;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
    margin: 0 auto;
    padding: 20px;
    align-items: center;
    color: white;
    text-align: center;
    padding: 100px 20px;
    margin-bottom: 40px;
    max-width: 70%;
">
    <h1 style="font-size: 2.5rem; margin-bottom: 20px;">Добро пожаловать в нашу спортивную школу!</h1>
    <p style="font-size: 1.2rem; max-width: 800px; margin: 0 auto;">Профессиональные тренеры, современные методики и индивидуальный подход к каждому спортсмену</p>
</section>

<!-- Блок достижений -->
<section class="achievements" style="
    max-width: 1200px;
    margin: 0 auto 60px;
    padding: 0 20px;
">
    <h2 style="text-align: center; margin-bottom: 40px; color: var(--primary-color);">Наши достижения</h2>
    
    <div class="achievements-grid" style="
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    ">
        <?php foreach($achievements as $item): ?>
        <div class="achievement-card" style="
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        ">
            <img src="<?= base_url('assets/images/' . $item['image']) ?>" alt="<?= $item['title'] ?>" style="
                width: 100%;
                height: 200px;
                object-fit: cover;
            ">
            <div style="padding: 20px;">
                <h3 style="margin-top: 0; color: var(--secondary-color);"><?= $item['title'] ?></h3>
                <p><?= $item['description'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Блок лучшего тренера -->
<section class="best-coach" style="
    background: #f9f9f9;
    padding: 60px 20px;
">
    <div style="
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 40px;
    ">
        <div style="flex: 1; min-width: 300px;">
            <img src="assets/images/coach2.jpg"
                 alt="<?= $best_coach['name'] ?>" 
                 style="
                    width: 100%;
                    max-width: 400px;
                    border-radius: 8px;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                "
                 >
        </div>
        
        <div style="flex: 2; min-width: 300px;">
            <h2 style="margin-top: 0; color: var(--primary-color);">Лучший тренер месяца</h2>
            <h3 style="color: var(--accent-color);"><?= $best_coach['name'] ?></h3>
            <p><strong>Специализация:</strong> <?= $best_coach['specialization'] ?></p>
            <p><strong>Опыт:</strong> <?= $best_coach['experience'] ?></p>
            <p><?= $best_coach['bio'] ?></p>
            <a href="/coaches" class="btn" style="
                display: inline-block;
                margin-top: 20px;
                background: var(--accent-color);
                color: white;
                padding: 10px 20px;
                text-decoration: none;
                border-radius: 4px;
            ">Все тренеры</a>
        </div>
    </div>
</section>