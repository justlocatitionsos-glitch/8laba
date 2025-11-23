<?php

/**
 * Екранування HTML (використовується у шаблонах)
 */
function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Валідація контактної форми.
 *
 * @param array $data ['name' => ..., 'email' => ..., 'message' => ...]
 * @return array Масив помилок: ключі name/email/message, якщо є проблеми.
 */
function validate_contact_form(array $data): array {
    $errors = [];

    $name = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');
    $message = trim($data['message'] ?? '');

    if ($name === '') {
        $errors['name'] = 'Імʼя є обовʼязковим';
    }

    if ($email === '') {
        $errors['email'] = 'Email є обовʼязковим';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Невірний формат email';
    }

    if ($message === '') {
        $errors['message'] = 'Повідомлення є обовʼязковим';
    } elseif (mb_strlen($message) < 10) {
        $errors['message'] = 'Повідомлення має містити щонайменше 10 символів';
    }

    return $errors;
}
