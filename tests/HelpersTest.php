<?php

use PHPUnit\Framework\TestCase;

/**
 * Тести для функцій з lib/helpers.php
 */
final class HelpersTest extends TestCase
{
    public function test_h_escapes_html_and_quotes(): void
    {
        $input = '<a href="test">O\'Reilly</a>';
        $result = h($input);

        $this->assertStringNotContainsString('<a', $result, 'HTML має бути екранований');
        $this->assertStringContainsString('&lt;a href=&quot;test&quot;&gt;O&#039;Reilly&lt;/a&gt;', $result);
    }

    public function test_validate_contact_form_ok_data_returns_no_errors(): void
    {
        $data = [
            'name' => 'Іван',
            'email' => 'ivan@example.com',
            'message' => 'Це тестове повідомлення довше 10 символів',
        ];

        $errors = validate_contact_form($data);

        $this->assertIsArray($errors);
        $this->assertCount(0, $errors, 'Для валідних даних помилок бути не повинно');
    }

    public function test_validate_contact_form_missing_name(): void
    {
        $data = [
            'name' => '',
            'email' => 'ivan@example.com',
            'message' => 'Нормальне повідомлення',
        ];

        $errors = validate_contact_form($data);

        $this->assertArrayHasKey('name', $errors);
    }

    public function test_validate_contact_form_invalid_email(): void
    {
        $data = [
            'name' => 'Іван',
            'email' => 'not-an-email',
            'message' => 'Нормальне повідомлення',
        ];

        $errors = validate_contact_form($data);

        $this->assertArrayHasKey('email', $errors);
    }

    public function test_validate_contact_form_too_short_message(): void
    {
        $data = [
            'name' => 'Іван',
            'email' => 'ivan@example.com',
            'message' => 'Коротко',
        ];

        $errors = validate_contact_form($data);

        $this->assertArrayHasKey('message', $errors);
    }
}
