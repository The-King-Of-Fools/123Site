<div class="auth-container">
    <div class="auth-form">
        <h2>Регистрация</h2>
        
        <?php if(isset($child_data)): ?>
        <div class="alert alert-info">
            <strong>Регистрация родителя для:</strong><br>
            <?= $child_data['child_name'] ?>, <?= $child_data['child_age'] ?> лет
        </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('errors')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('errors') ?>
        </div>
        <?php endif; ?>
        
        <form action="/auth/process_register" method="post">
            <div class="form-group">
                <label>ФИО *</label>
                <input type="text" name="full_name" required class="form-control" 
                       value="<?= set_value('full_name') ?>">
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required class="form-control"
                       value="<?= set_value('email') ?>">
            </div>
            
            <div class="form-group">
                <label>Пароль * (мин. 6 символов)</label>
                <input type="password" name="password" required class="form-control">
            </div>
            
            <div class="form-group">
                <label>Возраст *</label>
                <input type="number" name="age" required class="form-control" min="1" max="120"
                       value="<?= set_value('age') ?>">
            </div>
            
            <div class="form-group">
                <label>Телефон *</label>
                <input type="tel" name="phone" required class="form-control"
                       value="<?= set_value('phone') ?>" placeholder="+7 (999) 999-99-99">
            </div>
            
            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </form>
        
        <p style="margin-top: 20px;">
            Уже есть аккаунт? <a href="/auth/login">Войти</a>
        </p>
    </div>
</div>