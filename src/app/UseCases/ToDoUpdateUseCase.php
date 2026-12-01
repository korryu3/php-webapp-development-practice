<?php
declare(strict_types=1);

namespace App\UseCases;

use App\Repositories\ToDoInterface as ToDoRepositoryInterface;
use App\Entities\ToDo as ToDoEntity;

class ToDoUpdateUseCase {
    public function __construct(
        private ToDoRepositoryInterface $toDoRepository,
    ) {}

    public function execute(int $userId, int $todoId, string $title, ?string $body, ?string $due_date): void {
        $todo = $this->toDoRepository->getTodo($userId, $todoId);
        $todo->edit($title, $body, $due_date);
        $this->toDoRepository->update($todo);
    }
}
