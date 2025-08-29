    </div> <!-- Закрываем main-content -->
    <!-- Модальное окно для неавторизованных пользователей -->
    <div id="authModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Требуется авторизация</h2>
            <p>Вы не авторизованы. Необходимо войти в учетную запись, чтобы просмотреть профиль.</p>
            <div class="modal-buttons">
                <a href="/auth/login" class="btn-modal btn-primary">Войти</a>
                <button class="btn-modal btn-secondary" onclick="closeModal()">Отмена</button>
            </div>
        </div>
    </div>

    <script>
    // Функции для работы с модальным окном
    function showAuthModal() {
        document.getElementById('authModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('authModal').style.display = 'none';
    }

    // Закрытие по клику вне окна
    window.onclick = function(event) {
        const modal = document.getElementById('authModal');
        if (event.target == modal) {
            closeModal();
        }
    }

    // Закрытие по крестику
    document.querySelector('.close-modal').onclick = closeModal;
    </script>
    
    <footer style="
        background: var(--primary-color);
        color: white;
        padding: 30px 0;
        text-align: center;
        margin-top: 40px;
    ">
        <div style="
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        ">
            <div class="footer-section">
                <h3 style="color: var(--secondary-color); margin-top: 0;">О нас</h3>
                <p>Спортивная школа с 20-летней историей. Профессиональные тренеры и современные методики.</p>
            </div>
            
            <div class="footer-section">
                <h3 style="color: var(--secondary-color); margin-top: 0;">Контакты</h3>
                <p>г. Москва, ул. Спортивная, 15<br>
                Телефон: +7 (495) 123-45-67<br>
                Email: info@sportschool.ru</p>
            </div>
            
            <div class="footer-section">
                <h3 style="color: var(--secondary-color); margin-top: 0;">Соцсети</h3>
                <div style="display: flex; justify-content: center; gap: 15px;">
                    <a href="#" style="color: white; font-size: 20px;">VK</a>
                    <a href="#" style="color: white; font-size: 20px;">TG</a>
                    <a href="#" style="color: white; font-size: 20px;">YT</a>
                </div>
            </div>
        </div>
        
        <div style="
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        ">
            &copy; <?= date('Y') ?> Спортивная школа. Все права защищены.
        </div>
    </footer>
    
    <!-- Подключим Font Awesome для иконок -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>