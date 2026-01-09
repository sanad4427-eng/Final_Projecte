<?php

namespace App\Services;

use App\Models\Student;
use App\DTOs\StudentDTO;

class StudentService
{
    public function getAll()
    {
        return Student::with('department')->get();
    }

    public function store(StudentDTO $dto)
    {
        return Student::create($dto->toArray());
    }

    public function update(Student $student, StudentDTO $dto)
    {
        $student->update($dto->toArray());
        return $student;
    }

    public function delete(Student $student)
    {
        return $student->delete();
    }
}
