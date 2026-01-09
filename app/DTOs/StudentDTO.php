<?php

namespace App\DTOs;

class StudentDTO
{
    public function __construct(
        public string $stNo,
        public string $name,
        public string $email,
        public int $department_id,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['stNo'],
            $data['name'],
            $data['email'],
            $data['department_id'],
        );
    }

    public function toArray(): array
    {
        return [
            'stNo'          => $this->stNo,
            'name'          => $this->name,
            'email'         => $this->email,
            'department_id' => $this->department_id,
        ];
    }
}
