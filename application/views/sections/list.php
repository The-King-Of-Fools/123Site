<div class="container" style="max-width: 1200px; margin: 30px auto; padding: 0 20px;">
    <h1 style="text-align: center; margin-bottom: 40px; color: #2c3e50;">Список секций</h1>
    
    <!-- Сообщения об успехе/ошибке -->
    <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success" style="
        background: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    ">
        <?= $this->session->flashdata('success') ?>
    </div>
    <?php endif; ?>
    
    <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger" style="
        background: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    ">
        <?= $this->session->flashdata('error') ?>
    </div>
    <?php endif; ?>
    
    <div class="section-cards" style="
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
    ">
        <?php foreach($sections as $section): ?>
        <div class="card" style="
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        ">
            <div class="card-body" style="padding: 25px;">
                <h3 style="margin-top: 0; color: #3498db;"><?= htmlspecialchars($section['name']) ?></h3>
                
                <p style="margin-bottom: 10px;">
                    <strong>Тренер:</strong> 
                    <?= $section['coach_name'] ?? 'Не назначен' ?>
                </p>
                
                <p style="margin-bottom: 20px;">
                    <?= nl2br(htmlspecialchars($section['description'])) ?>
                </p>
                
                <div class="card-actions" style="
                    display: flex;
                    gap: 15px;
                    margin-top: 20px;
                ">
                    <!-- Кнопка "Подробнее" - ссылка -->
                    <a href="/sections/view/<?= $section['id'] ?>" 
                       class="btn btn-info" 
                       style="
                           padding: 8px 15px;
                           background: #3498db;
                           color: white;
                           text-decoration: none;
                           border-radius: 5px;
                           flex: 1;
                           text-align: center;
                       ">
                        Подробнее
                    </a>
                    
                    <?php if($is_logged_in): ?>
                        <!-- Кнопка "Записаться" - ФОРМА -->
                        <form action="/sections/enroll/<?= $section['id'] ?>" method="post" style="flex: 1; margin: 0;">
                            <button type="submit" 
                                   class="btn btn-primary" 
                                   style="
                                       width: 100%;
                                       padding: 8px 15px;
                                       background: #2ecc71;
                                       color: white;
                                       border: none;
                                       border-radius: 5px;
                                       cursor: pointer;
                                   ">
                                Записаться
                            </button>
                        </form>
                    <?php else: ?>
                        <!-- Для неавторизованных -->
                        <button onclick="showAuthAlert()" 
                                class="btn btn-secondary" 
                                style="
                                    padding: 8px 15px;
                                    background: #95a5a6;
                                    color: white;
                                    border: none;
                                    border-radius: 5px;
                                    flex: 1;
                                    cursor: pointer;
                                ">
                            Записаться
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function showAuthAlert() {
    alert('Для записи в секцию необходимо авторизоваться!');
    window.location.href = '/auth/login';
}
</script>