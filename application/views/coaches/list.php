<div class="container" style="max-width: 1200px; margin: 30px auto; padding: 0 20px;">
    <h1 style="text-align: center; margin-bottom: 40px;">Наши тренеры</h1>
    
    <?php foreach($coaches as $coach): ?>
    <div class="coach-card" style="
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin-bottom: 60px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
    ">
        <!-- Основная информация -->
        <div style="flex: 1; min-width: 300px; padding: 25px;">
            <img src="<?= base_url($coach['photo_path'] ?? 'assets/images/default_coaches.png') ?>" 
                 alt="<?= htmlspecialchars($coach['full_name']) ?>" 
                 style="
                     width: 100%;
                     max-width: 350px;
                     border-radius: 8px;
                     margin-bottom: 20px;
                 ">
                 
            <h2 style="margin-top: 0; color: #2c3e50;"><?= htmlspecialchars($coach['full_name']) ?></h2>
            <p><strong>Специализация:</strong> <?= htmlspecialchars($coach['specialization']) ?></p>
            <p><strong>Стаж:</strong> <?= $coach['experience'] ?> лет</p>
            
            <h3 style="color: #3498db;">Биография</h3>
            <div style="line-height: 1.6;">
                <?= nl2br(htmlspecialchars($coach['bio'])) ?>
            </div>
        </div>
        
        <!-- Фотоальбом (карусель) -->
        <div style="flex: 1; min-width: 300px; padding: 25px;">
            <h3 style="color: #3498db; margin-top: 0;">Фотоальбом</h3>
            
            <div id="carousel-<?= $coach['id'] ?>" class="carousel" style="
                position: relative;
                max-width: 500px;
                margin: 0 auto;
            ">
                <div class="carousel-inner" style="
                    display: flex;
                    overflow: hidden;
                    border-radius: 8px;
                ">
                    <?php 
                    $gallery = json_decode($coach['gallery'] ?? '[]', true);
                    if(!empty($gallery)): 
                        foreach($gallery as $index => $photo): 
                    ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" style="
                            min-width: 100%;
                            transition: transform 0.5s;
                        ">
                            <img src="<?= base_url($photo) ?>" 
                                 alt="Фото тренера" 
                                 style="width: 100%;">
                        </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                        <div class="carousel-item active"><center>
                            <img src="<?= base_url('assets/images/no-photos.jpg') ?>" 
                                 alt="Нет фотографий" 
                                 style="width: 30%;"></center>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if(!empty($gallery)): ?>
                <button class="carousel-prev" onclick="moveSlide('<?= $coach['id'] ?>', -1)" style="
                    position: absolute;
                    left: 10px;
                    top: 50%;
                    transform: translateY(-50%);
                    background: rgba(0,0,0,0.5);
                    color: white;
                    border: none;
                    border-radius: 50%;
                    width: 40px;
                    height: 40px;
                    cursor: pointer;
                ">&lt;</button>
                
                <button class="carousel-next" onclick="moveSlide('<?= $coach['id'] ?>', 1)" style="
                    position: absolute;
                    right: 10px;
                    top: 50%;
                    transform: translateY(-50%);
                    background: rgba(0,0,0,0.5);
                    color: white;
                    border: none;
                    border-radius: 50%;
                    width: 40px;
                    height: 40px;
                    cursor: pointer;
                ">&gt;</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>
// Простая карусель без jQuery
function moveSlide(coachId, direction) {
    const carousel = document.querySelector(`#carousel-${coachId} .carousel-inner`);
    const items = carousel.querySelectorAll('.carousel-item');
    const activeIndex = Array.from(items).findIndex(item => item.classList.contains('active'));
    
    let newIndex = activeIndex + direction;
    if(newIndex < 0) newIndex = items.length - 1;
    if(newIndex >= items.length) newIndex = 0;
    
    items[activeIndex].classList.remove('active');
    items[newIndex].classList.add('active');
    
    carousel.style.transform = `translateX(-${newIndex * 100}%)`;
}
</script>