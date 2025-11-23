<?php

/**
 * Простий Mock-об'єкт замість реальної бази даних.
 * Дозволяє емулювати відповіді на запити SELECT.
 */
class MockResult
{
    private array $row;

    public function __construct(array $row)
    {
        $this->row = $row;
    }

    public function fetch_assoc(): array
    {
        return $this->row;
    }
}

class MockDB
{
    public array $lastQueries = [];

    public function query(string $sql): MockResult
    {
        // Запам'ятовуємо виклик (Spy-поведінка)
        $this->lastQueries[] = $sql;

        if (stripos($sql, 'FROM settings') !== false) {
            return new MockResult([
                'site_name'      => 'Mock Site',
                'hero_title'     => 'Mock Hero',
                'hero_subtitle'  => 'Mock Subtitle',
                'about_text'     => 'Mock about text',
                'about_small'    => 'Mock small',
                'about_image'    => 'public/mock.jpg',
            ]);
        }

        if (stripos($sql, 'FROM services') !== false) {
            return new MockResult([
                'title'       => '<b>Mock Service</b>',
                'description' => 'Mock description',
                'image'       => 'mock-service.jpg',
            ]);
        }

        return new MockResult([]);
    }
}
