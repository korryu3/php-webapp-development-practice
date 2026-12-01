<?php
declare(strict_types=1);

namespace App\UseCases;

use App\UseCases\Repositories\ToDoRepositoryInterface;
use App\Entities\ToDo as ToDoEntity;

class ToDoDeleteUseCase {
    public function __construct(
        private ToDoRepositoryInterface $toDoRepository,
    ) {}

    public function execute(int $userId, int $todoId): void {
        $this->toDoRepository->delete($userId, $todoId);
    }
}
