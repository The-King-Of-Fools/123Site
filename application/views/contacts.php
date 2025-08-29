<?= $this->include('templates/header') ?>

<h1>Контакты</h1>

<div class="row">
    <div class="col-md-6">
        <h3>Контактная информация</h3>
        <p><strong>Адрес:</strong> <?= $address ?></p>
        <p><strong>Телефон:</strong> <?= $phone ?></p>
        <p><strong>Email:</strong> <?= $email ?></p>
    </div>
    <div class="col-md-6">
        <h3>Обратная связь</h3>
        <form action="/contacts/send" method="post">
            <div class="mb-3">
                <label for="name" class="form-label">Ваше имя</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Сообщение</label>
                <textarea class="form-control" id="message" name="message" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Отправить</button>
        </form>
    </div>
</div>

<?= $this->include('templates/footer') ?>