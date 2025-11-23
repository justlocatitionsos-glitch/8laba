<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../lib/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validate_contact_form($_POST);

    if ($errors) {
        // Для спрощення — просто виводимо масив помилок
        header('Content-Type: text/plain; charset=utf-8');
        echo "Форма містить помилки:\n";
        print_r($errors);
    } else {
        // Тут могла б бути логіка збереження у БД / надсилання email
        header('Content-Type: text/plain; charset=utf-8');
        echo "Дякуємо! Ваше повідомлення надіслано.";
    }
} else {
    http_response_code(405);
    echo "Method Not Allowed";
}
