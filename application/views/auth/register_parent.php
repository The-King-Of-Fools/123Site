<div class="auth-container">
    <div class="auth-form">
        <h2>Регистрация родителя</h2>
        
        <div class="alert alert-warning">
            <strong>Внимание!</strong><br>
            Для регистрации ребенка младше 18 лет требуется регистрация родителя.<br>
            Ребенок: <strong><?= $child_data['child_name'] ?> (<?= $child_data['child_age'] ?> лет)</strong>
        </div>
        
        <form action="/auth/process_register" method="post">
            <input type="hidden" name="child_registration" value="true">
            
            <div class="form-group">
                <label>Ваше ФИО (родителя) *</label>
                <input type="text" name="username" required class="form-control">
            </div>
            
            <div class="form-group">
                <label>Ваш Email *</label>
                <input type="email" name="email" required class="form-control">
            </div>
            
            <div class="form-group">
                <label>Пароль * (мин. 6 символов)</label>
                <input type="password" name="password" required class="form-control">
            </div>
            
            <div class="form-group">
                <label>Ваш возраст *</label>
                <input type="number" name="age" required class="form-control" min="18" max="120">
            </div>
            
            <div class="form-group">
                <label>Ваш телефон *</label>
                <input type="tel" name="phone" required class="form-control" placeholder="+7 (999) 999-99-99">
            </div>
            
            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">Зарегистрироваться как родитель</button>
                <button type="button" onclick="cancelRegistration()" class="btn btn-secondary">Отмена</button>
            </div>
        </form>
    </div>
</div>

<script>
function cancelRegistration() {
    if (confirm('Вы уверены? Данные ребенка будут удалены.')) {
        window.location.href = '/auth/cancel_child_registration';
    }
}
</script>