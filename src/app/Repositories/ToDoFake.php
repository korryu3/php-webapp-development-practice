<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Entities\ToDo as ToDoEntity;

class ToDoFake implements ToDoInterface {

    public function getToDoDatum(): array {
        return [
            "id" => 12,
            "user_id" => 345,
            "title" => "fake title",
            "body" => "fake body",
            "completed_at" => null,
        ];
    }
    
    /**
     * 指定したユーザーのToDoを1件取得します。
     */
    public function getTodo(int $userId, int $todoId): ToDoEntity
    {
        $datum = $this->getToDoDatum();
        return new ToDoEntity(...$datum);
    }


    /**
     * 指定したユーザーのToDo一覧を取得します。
     *
     * @return array<int, TodoEntity>
     */
    public function getTodos(int $userId): array
    {
        return [];
    }

    /**
     * 指定したユーザーの完了済みToDo一覧を取得します。
     *
     * @return array<int, ToDoEntity>
     */
    public function getCompletedTodos(int $userId): array
    {
        return [];
    }

    /**
     * 情報のinsert
     */
    public function insert(ToDoEntity $todoEntity) {
        
    }
    
    /**
     * 情報のupdate
     */
    public function update(ToDoEntity $todoEntity) {
    }

    /**
     * 完了
     */
    public function complete(int $userId, int $todoId) {
    }

    /**
     * 削除
     */
    public function delete(int $userId, int $todoId) {
    }
    
}
