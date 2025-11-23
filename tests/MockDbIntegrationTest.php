<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/mocks/MockDB.php';

/**
 * Тести, що демонструють використання Mock/Spy об'єкта замість реальної БД.
 *
 * Тут ми емулюємо інтеграцію між "шаром доступу до даних" та функцією представлення.
 */
final class MockDbIntegrationTest extends TestCase
{
    /**
     * Проста функція, яка імітує отримання налаштувань сайту з довільного об'єкта БД.
     * Це умовний "компонент А", який ми тестуємо в інтеграції з MockDB.
     */
    private function loadSiteSettings($db): array
    {
        $result = $db->query('SELECT * FROM settings LIMIT 1');
        return $result->fetch_assoc();
    }

    public function test_mockdb_returns_fake_settings_row(): void
    {
        $db = new MockDB();

        $settings = $this->loadSiteSettings($db);

        $this->assertSame('Mock Site', $settings['site_name']);
        $this->assertSame('Mock Hero', $settings['hero_title']);

        // Перевіряємо Spy-поведінку: запит збережено у lastQueries
        $this->assertNotEmpty($db->lastQueries, 'MockDB повинен запамʼятовувати виклики query().');
        $this->assertStringContainsString('FROM settings', $db->lastQueries[0]);
    }

    public function test_mockdb_data_can_be_escaped_with_h(): void
    {
        $db = new MockDB();

        $serviceRow = $db->query('SELECT * FROM services LIMIT 1')->fetch_assoc();

        // У назві сервісу є HTML-теги, які мають бути екрановані функцією h()
        $escapedTitle = h($serviceRow['title']);

        $this->assertStringNotContainsString('<b>', $escapedTitle, 'HTML-теги не повинні бути присутніми після екранування.');
        $this->assertStringContainsString('&lt;b&gt;Mock Service&lt;/b&gt;', $escapedTitle);
    }
}
