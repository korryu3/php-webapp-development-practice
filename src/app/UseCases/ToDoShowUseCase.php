<?php
declare(strict_types=1);

namespace App\UseCases;

use App\Repositories\ToDoInterface as ToDoRepositoryInterface;
use App\Entities\ToDo as ToDoEntity;

class ToDoShowUseCase {
    public function __construct(
        private ToDoRepositoryInterface $toDoRepository,
    ) {}

    public function execute(int $user_id, int $todo_id): ToDoEntity {
        $todoEntity = $this->toDoRepository->getTodo($user_id, $todo_id);
        return $todoEntity;
    }

}