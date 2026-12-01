<?php
declare(strict_types=1);

namespace App\UseCases;

use App\Repositories\ToDoInterface as ToDoRepositoryInterface;
use App\Entities\ToDo as ToDoEntity;

class ToDoCompleteUseCase {
    public function __construct(
        private ToDoRepositoryInterface $toDoRepository,
    ) {}

    public function execute(int $userId, int $todoId, string $completed_at): void {
        $todo = $this->toDoRepository->getTodo($userId, $todoId);
        $todo->complete($completed_at);
        $this->toDoRepository->update($todo);
    }
}
