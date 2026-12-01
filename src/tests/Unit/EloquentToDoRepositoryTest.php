<?php

namespace Tests\Unit;

use App\Entities\ToDo as ToDoEntity;
use App\Infrastructure\EloquentToDoRepository;
use App\Models\Todo;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use ReflectionMethod;
use Tests\TestCase;

class EloquentToDoRepositoryTest extends TestCase
{
    // テストごとにDBを作り直し、他のテストデータの影響を受けないようにします。
    use RefreshDatabase;

    public function test_get_todos_returns_only_specified_users_todos(): void
    {
        // ToDoの所有者を区別するため、2人のユーザーを用意します。
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $now = now();

        // insert()に配列を複数渡すと、1回のSQLで複数のToDoを登録できます。
        // insert()ではcreated_atとupdated_atが自動入力されないため、ここで指定します。
        Todo::query()->insert([
            [
                'user_id' => $user->id,
                'title' => '期限未設定のToDo',
                'due_date' => null,
                'completed_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $user->id,
                'title' => '同一期限でIDが小さいToDo',
                'due_date' => '2026-08-18',
                'completed_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $user->id,
                'title' => '同一期限でIDが大きいToDo',
                'due_date' => '2026-08-18',
                'completed_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $user->id,
                'title' => '期限が早いToDo',
                'due_date' => '2026-08-17',
                'completed_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $otherUser->id,
                'title' => '他のユーザーのToDo',
                'due_date' => null,
                'completed_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $user->id,
                'title' => '完了済みのToDo',
                'due_date' => null,
                'completed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $toDoRepository = new EloquentToDoRepository();
        $todos = $toDoRepository->getTodos($user->id);

        $titles = [];
        foreach ($todos as $t) {
            $titles[] = $t->title;
        };

        // 指定したユーザーのToDoだけが取得されることを確認します。
        $this->assertCount(4, $todos);

        // 期限未設定、期限の昇順、同一期限ではIDの昇順に並ぶことを確認します。
        $this->assertSame(
            [
                '期限未設定のToDo',
                '期限が早いToDo',
                '同一期限でIDが小さいToDo',
                '同一期限でIDが大きいToDo',
            ],
            $titles,
        );
    }

    public function test_get_completed_todos_returns_completed_todos_in_completed_at_order(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $now = now()->startOfSecond();

        // insert()で複数のテストデータを1回のSQLで登録します。
        Todo::query()->insert([
            [
                'user_id' => $user->id,
                'title' => '先に完了したToDo',
                'completed_at' => $now->copy()->subHour(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $user->id,
                'title' => '後に完了したToDo',
                'completed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $user->id,
                'title' => '未完了のToDo',
                'completed_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $otherUser->id,
                'title' => '他のユーザーの完了済みToDo',
                'completed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $toDoRepository = new EloquentToDoRepository();
        $todos = $toDoRepository->getCompletedTodos($user->id);

        $titles = [];
        foreach ($todos as $t) {
            $titles[] = $t->title;
        };

        $this->assertSame(
            ['後に完了したToDo', '先に完了したToDo'],
            $titles,
        );
    }

    public function test_repositoryのupdateにcompleted_atを入れたentityを渡すとcompleted_atがDBに保存される(): void
    {
        $user = User::factory()->create();
        
        $todo = new Todo;
        $todo->user_id = $user->id;
        $todo->title = "未完了のToDo";
        $todo->save();

        $toDoRepository = new EloquentToDoRepository();
        $todoEntity = new ToDoEntity(id: $todo->id, user_id: $user->id, title: $todo->title, completed_at: "2026-04-01");
        $toDoRepository->update($todoEntity);

        $updatedTodo = Todo::query()
            ->where('user_id', $user->id)
            ->findOrFail($todo->id);

        $this->assertSame(
            "2026-04-01 00:00:00",
            $updatedTodo->completed_at?->format('Y-m-d H:i:s'),
        );
    }
}
