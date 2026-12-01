<?php
declare(strict_types=1);

namespace App\UseCases;

use App\Repositories\ToDoInterface as ToDoRepositoryInterface;
use App\Entities\ToDo as ToDoEntity;

class ToDoCompletedUseCase {
    public function __construct(
        private ToDoRepositoryInterface $toDoRepository,
    ) {}

    public function execute(int $userId): array {
        return $this->toDoRepository->getCompletedTodos($userId);
    }
}
