<?php
declare(strict_types=1);

namespace App\Repositories;

// RepositoryだけでModelsを使ってる状態にしたい！
use App\Entities\ToDo as ToDoEntity;

interface ToDoInterface {
    public function getTodo(int $userId, int $todoId): ToDoEntity;

    /**
     * 指定したユーザーのToDo一覧を取得します。
     *
     * @return array<int, TodoEntity>
     */
    public function getTodos(int $userId): array;

    /**
     * 指定したユーザーの完了済みToDo一覧を取得します。
     *
     * @return array<int, ToDoEntity>
     */
    public function getCompletedTodos(int $userId): array;

    /**
     * 情報のinsert
     */
    public function insert(ToDoEntity $todoEntity);
    
    /**
     * 情報のupdate
     */
    public function update(ToDoEntity $todoEntity);

    /**
     * 完了
     */
    public function complete(int $userId, int $todoId);

    /**
     * 削除
     */
    public function delete(int $userId, int $todoId);
    
}
