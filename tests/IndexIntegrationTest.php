<?php
use PHPUnit\Framework\TestCase;

final class IndexIntegrationTest extends TestCase
{
    private $db;

    protected function setUp(): void
    {
        $this->db = new mysqli("localhost", "root", "", "lab1");

        // Load SQL fixtures
        $sql = file_get_contents(__DIR__ . "/fixtures/test_data.sql");
        foreach (explode(";", $sql) as $query) {
            $trim = trim($query);
            if ($trim !== "") {
                $this->db->query($trim);
            }
        }
    }

    public function test_index_renders_site_title_from_settings()
    {
        $html = file_get_contents("http://localhost/lab1/index.php");
        $this->assertStringContainsString("Test Site", $html);
    }

    public function test_services_block_displays_services_from_db()
    {
        $html = file_get_contents("http://localhost/lab1/index.php");
        $this->assertStringContainsString("Service 1", $html);
    }

    public function test_services_titles_are_escaped()
    {
        $html = file_get_contents("http://localhost/lab1/index.php");
        $this->assertStringNotContainsString("<script>", $html);
    }

    public function test_news_are_sorted_by_date_desc()
    {
        $html = file_get_contents("http://localhost/lab1/index.php");

        $pos_new = strpos($html, "Latest news");
        $pos_old = strpos($html, "Old news");

        $this->assertNotFalse($pos_new);
        $this->assertNotFalse($pos_old);
        $this->assertTrue($pos_new < $pos_old);
    }
}
?>
