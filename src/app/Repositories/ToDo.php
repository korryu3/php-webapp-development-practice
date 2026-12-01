<?php
declare(strict_types=1);

namespace App\Repositories;

// RepositoryだけでModelsを使ってる状態にしたい！
use App\Models\Todo as TodoModel;
use App\Entities\ToDo as ToDoEntity;

class ToDo implements ToDoInterface {
    /**
     * 指定したユーザーのToDoを1件取得します。
     *
     * URLのIDだけで検索すると、他のユーザーのToDoも取得できてしまいます。
     * ログインユーザーのIDでも絞り込み、見つからない場合はModelNotFoundExceptionを投げます。
     */
    public function getTodo(int $userId, int $todoId): ToDoEntity
    {
        $todo = TodoModel::query()
            ->where('user_id', $userId)
            ->findOrFail($todoId);
        $entity = new ToDoEntity(...$todo->toArray());  // 名前付き引数で突っ込む

        return $entity;
    }


    /**
     * 指定したユーザーのToDo一覧を取得します。
     *
     * @return array<int, TodoEntity>
     */
    public function getTodos(int $userId): array
    {
        // 他のユーザーのToDoを取得しないよう、ユーザーIDで絞り込みます。
        // TopPageには未完了のToDoだけを表示します。
        // MySQLでは日付の昇順にすると、期限がNULLのToDoが先頭に並びます。
        // 期限が同じ場合は、並び順が一定になるようIDの昇順で取得します。
        $todos = TodoModel::query()
            ->where('user_id', $userId)
            ->whereNull('completed_at')
            ->orderBy('due_date')
            ->orderBy('id')
            ->get();

        $entities = [];
        foreach ($todos as $todo) {
            $entities[] = new ToDoEntity(...$todo->toArray());
        }

        return $entities;
    }

    /**
     * 指定したユーザーの完了済みToDo一覧を取得します。
     *
     * @return array<int, ToDoEntity>
     */
    public function getCompletedTodos(int $userId): array
    {
        // 完了済みのToDoだけを、最近完了した順に取得します。
        // 完了日時が同じ場合は、並び順が一定になるようIDの昇順にします。
        $todos = TodoModel::query()
            ->where('user_id', $userId)
            ->whereNotNull('completed_at')
            ->orderByDesc('completed_at')
            ->orderBy('id')
            ->get();
        $entities = [];
        foreach ($todos as $todo) {
            $entities[] = new ToDoEntity(...$todo->toArray());
        }
    
        return $entities;
    }

    /**
     * 情報のinsert
     */
    public function insert(ToDoEntity $todoEntity) {
        $todo = new TodoModel;

        $validatedData = $todoEntity->getFillDatum();
        $todo->fill($validatedData);
        $todo->user_id = $todoEntity->user_id;

        $todo->save();
    }
    
    /**
     * 情報のupdate
     */
    public function update(ToDoEntity $todoEntity) {
        $todo = TodoModel::query()
            ->where('user_id', $todoEntity->user_id)
            ->findOrFail($todoEntity->id);

        $validatedData = $todoEntity->getFillDatum();
        $todo->fill($validatedData);
        $todo->completed_at = $validatedData['completed_at'];
        $todo->save();  // upsert
    }

    /**
     * 完了
     */
    public function complete(int $userId, int $todoId) {

        $todo = TodoModel::query()
            ->where('user_id', $userId)
            ->findOrFail($todoId);

        $todo->completed_at = now();
        $todo->save();        
    }

    /**
     * 削除
     */
    public function delete(int $userId, int $todoId) {
        $todo = TodoModel::query()
            ->where('user_id', $userId)
            ->findOrFail($todoId);

        $todo->delete();
    }
    
}
