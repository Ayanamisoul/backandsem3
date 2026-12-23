<?php
// Минимальный модульный тест, который проверяет запуск PHPUnit.

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Проверка успешного ответа главной страницы.
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }
}
