<?php

declare(strict_types=1);

namespace Tests;

use App\UserTableWrapper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class UserTableWrapperTest extends TestCase
{
    public static function rowsProvider(): array
    {
        return [
            'одна строка' => [
                [['name' => 'Ivan', 'email' => 'ivan@example.com']],
            ],
            'несколько строк' => [
                [
                    ['name' => 'Ivan', 'email' => 'ivan@example.com'],
                    ['name' => 'Petr', 'email' => 'petr@example.com'],
                ],
            ],
            'пустая строка' => [
                [[]],
            ],
        ];
    }

    public static function updatesProvider(): array
    {
        return [
            'обновление одного поля' => [
                ['name' => 'Petr', 'email' => 'petr@example.com'],
                ['name' => 'Maria'],
                ['name' => 'Maria', 'email' => 'petr@example.com'],
            ],
            'полная замена' => [
                ['name' => 'Petr', 'email' => 'petr@example.com'],
                ['name' => 'Anna', 'email' => 'anna@example.com'],
                ['name' => 'Anna', 'email' => 'anna@example.com'],
            ],
            'пустое обновление' => [
                ['name' => 'Petr', 'email' => 'petr@example.com'],
                [],
                ['name' => 'Petr', 'email' => 'petr@example.com'],
            ],
        ];
    }

    #[DataProvider('rowsProvider')]
    public function testInsertAddsRow(array $rows): void
    {
        $table = new UserTableWrapper();

        foreach ($rows as $row) {
            $table->insert($row);
        }

        $this->assertSame($rows, $table->get());
    }

    #[DataProvider('updatesProvider')]
    public function testUpdateMergesValues(
        array $initial,
        array $values,
        array $expected,
    ): void {
        $table = new UserTableWrapper();
        $table->insert($initial);

        $result = $table->update(0, $values);

        $this->assertSame($expected, $result);
        $this->assertSame($expected, $table->get()[0]);
    }

    public function testUpdateReturnsUpdatedRow(): void
    {
        $table = new UserTableWrapper();
        $table->insert(['name' => 'Ivan']);

        $result = $table->update(0, ['age' => 30]);

        $this->assertSame(['name' => 'Ivan', 'age' => 30], $result);
    }

    public function testUpdateNonexistentIdThrows(): void
    {
        $table = new UserTableWrapper();

        $this->expectException(\OutOfBoundsException::class);
        $table->update(5, ['name' => 'X']);
    }

    public function testDeleteRemovesRow(): void
    {
        $table = new UserTableWrapper();
        $table->insert(['name' => 'Ivan']);
        $table->insert(['name' => 'Petr']);

        $table->delete(0);

        $this->assertSame([1 => ['name' => 'Petr']], $table->get());
    }

    public function testDeleteNonexistentIdThrows(): void
    {
        $table = new UserTableWrapper();

        $this->expectException(\OutOfBoundsException::class);
        $table->delete(42);
    }

    public function testGetOnEmptyTableReturnsEmptyArray(): void
    {
        $table = new UserTableWrapper();

        $this->assertSame([], $table->get());
    }

    public function testUpdateDeletedIdThrows(): void
    {
        $table = new UserTableWrapper();
        $table->insert(['name' => 'Ivan']);
        $table->delete(0);

        $this->expectException(\OutOfBoundsException::class);
        $table->update(0, ['name' => 'Petr']);
    }

    public function testDeletePreservesKeys(): void
    {
        $table = new UserTableWrapper();
        $table->insert(['name' => 'Ivan']);
        $table->insert(['name' => 'Petr']);
        $table->insert(['name' => 'Anna']);

        $table->delete(1);

        $this->assertSame(
            [0 => ['name' => 'Ivan'], 2 => ['name' => 'Anna']],
            $table->get(),
        );
    }
}
