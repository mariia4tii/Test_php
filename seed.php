<?php
require 'config.php';

$users = ['Иван Петров', 'Мария Сидорова', 'Алексей Иванов', 'Елена Кузнецова', 'Дмитрий Смирнов'];
$userIds = [];

foreach ($users as $name) {
    $stmt = $db->prepare("INSERT INTO users (name) VALUES (?)");
    $stmt->execute([$name]);
    $userIds[] = $db->lastInsertId();
}

$titles = [
    ['Разработка сайта', 50000.00],
    ['Дизайн логотипа', 15000.50],
    ['SEO оптимизация', 30000.00],
    ['Консультация', 5000.00],
    ['Техническая поддержка', 12000.00],
    ['Мобильное приложение', 75000.00],
    ['Веб-приложение', 45000.00],
    ['Аудит безопасности', 25000.00],
    ['Обучение персонала', 18000.00],
    ['Рекламная кампания', 35000.00]
];

foreach ($userIds as $userId) {
    $numOrders = rand(2, 5);
    for ($i = 0; $i < $numOrders; $i++) {
        $randomOrder = $titles[array_rand($titles)];
        $title = $randomOrder[0];
        $cost = $randomOrder[1];
        
        $stmt = $db->prepare("INSERT INTO orders (title, cost, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $cost, $userId]);
    }
}
?>