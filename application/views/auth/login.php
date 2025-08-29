<?php
// Получаем данные из сессии
$auth_message = $this->session->flashdata('auth_message');
$redirect_url = $this->session->flashdata('redirect_url');
$errors = $this->session->flashdata('errors');
$email = $this->session->flashdata('email');
?>

<div class="auth-container">
    <div class="auth-form">
        <h2>Вход в систему</h2>
        
        <!-- Сообщение о необходимости авторизации -->
        <?php if($auth_message): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <?= $auth_message ?>
        </div>
        <?php endif; ?>
        
        <!-- Сообщения об ошибках -->
        <?php if($errors): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> <?= $errors ?>
        </div>
        <?php endif; ?>
        
        <form action="<?= site_url('auth/process_login') ?>" method="post">
            <!-- Скрытое поле для редиректа -->
            <input type="hidden" name="redirect_url" value="<?= $redirect_url ?>">
            
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email:</label>
                <input type="email" name="email" required class="form-control"
                       placeholder="ваш@email.com"
                       value="<?= htmlspecialchars($email ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Пароль:</label>
                <input type="password" name="password" required class="form-control"
                       placeholder="Введите ваш пароль">
            </div>
            
            <!-- Опция "Запомнить меня" -->
            <div class="form-group">
                <label style="display: inline-flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="remember">
                    Запомнить меня
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Войти
            </button>
        </form>
        
        <div class="auth-links">
            <p>Нет аккаунта? <a href="<?= site_url('auth/register') ?>">Зарегистрироваться</a></p>
            <p><a href="/auth/forgot_password">Забыли пароль?</a></p>
        </div>
    </div>
</div>

<!-- стили  -->
<style>
.auth-container {
    max-width: 400px;
    margin: 50px auto;
    padding: 20px;
}

.auth-form {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert-info {
    background: #d4edff;
    border: 1px solid #b8daff;
    color: #004085;
}

.alert-danger {
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #2c3e50;
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    box-sizing: border-box;
}

.form-control:focus {
    border-color: #3498db;
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.btn-primary {
    width: 100%;
    padding: 12px;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-primary:hover {
    background: #2980b9;
}

.auth-links {
    margin-top: 30px;
    text-align: center;
    border-top: 1px solid #eee;
    padding-top: 20px;
}

.auth-links a {
    color: #3498db;
    text-decoration: none;
}

.auth-links a:hover {
    text-decoration: underline;
}
</style>