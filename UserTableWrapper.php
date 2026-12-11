<?php

declare(strict_types=1);

namespace App;

interface UserTableWrapperInterface
{
    public function insert(array $values): void;

    public function update(int $id, array $values): array;

    public function delete(int $id): void;

    public function get(): array;
}

final class UserTableWrapper implements UserTableWrapperInterface
{
    /** @var array<int, array<string, mixed>> */
    private array $rows = [];

    /**
     * @param array<string, mixed> $values
     */
    public function insert(array $values): void
    {
        $this->rows[] = $values;
    }

    /**
     * @param array<string, mixed> $values
     * @return array<string, mixed>
     */
    public function update(int $id, array $values): array
    {
        if (!array_key_exists($id, $this->rows)) {
            throw new \OutOfBoundsException("Row with id $id does not exist");
        }

        $this->rows[$id] = array_merge($this->rows[$id], $values);

        return $this->rows[$id];
    }

    public function delete(int $id): void
    {
        if (!array_key_exists($id, $this->rows)) {
            throw new \OutOfBoundsException("Row with id $id does not exist");
        }

        unset($this->rows[$id]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function get(): array
    {
        return $this->rows;
    }
}
