<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Спортивная школа' ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #333;
            line-height: 1.6;
        }
        
        /* Навигационная панель */
        .navbar {
            background: var(--primary-color);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
            padding: 15px 0;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .nav-item {
            position: relative;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            padding: 20px 15px;
            display: block;
            transition: background 0.3s;
        }
        
        .nav-link:hover {
            background: var(--secondary-color);
        }
        
        .active {
            background: var(--accent-color);
        }
        
        /* Основное содержимое */
        .main-content {
            min-height: calc(100vh - 120px);
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="/" class="logo">СпортШкола</a>
            <ul class="nav-menu">
                <li class="nav-item"><a href="/" class="nav-link <?= (current_url() == base_url()) ? 'active' : '' ?>">Главная</a></li>
                <li class="nav-item"><a href="/sections" class="nav-link <?= (strpos(current_url(), 'sections') !== false) ? 'active' : '' ?>">Секции</a></li>
                <li class="nav-item"><a href="/coaches" class="nav-link <?= (strpos(current_url(), 'coaches') !== false) ? 'active' : '' ?>">Тренеры</a></li>
                
                <?php if($this->session->userdata('logged_in')): ?>
                    <li class="nav-item"><a href="/profile" class="nav-link <?= (strpos(current_url(), 'profile') !== false) ? 'active' : '' ?>">Профиль</a></li>
                    <li class="nav-item"><a href="/auth/logout" class="nav-link">Выйти</a></li>
                <?php else: ?>
                    <li class="nav-item"><a href="/auth/login" class="nav-link btn-login">Войти</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    
    <div class="main-content">