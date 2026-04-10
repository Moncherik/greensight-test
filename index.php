<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | Тестовое задание</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f8f9fa; }
        .registration-container { max-width: 500px; margin-top: 50px; }
    </style>
</head>
<body>

<div class="container registration-container">
<div id="response-message"></div>

<div class="card shadow">
<div class="card-body p-4">
    <h3 class="card-title text-center mb-4">Создать аккаунт</h3>
    
    <form id="registration-form">
        
        <div class="mb-3">
            <label for="firstName" class="form-label">Имя</label>
            <input type="text" name="first_name" id="first_name" class="form-control" placeholder="Введите имя" required>
        </div>

        <div class="mb-3">
            <label for="lastName" class="form-label">Фамилия</label>
            <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Введите фамилию" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Электронная почта</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="name@example.com" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="" required>
        </div>

        <div class="mb-3">
            <label for="password_confirm" class="form-label">Повторите пароль</label>
            <input type="password" name="password_confirm" id="password_confirm" class="form-control" placeholder="" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>
    </form>
</div>
</div>
</div>

<script src="assets/js/script.js"></script>

</body>
</html>