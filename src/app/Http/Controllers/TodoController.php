<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest;
use App\Entities\ToDo as ToDoEntity;
use App\Entities\ToDoAlreadyCompletedException;
use App\UseCases\ToDoShowUseCase;
use App\UseCases\ToDoStoreUseCase;
use App\UseCases\ToDoUpdateUseCase;
use App\Repositories\ToDo as ToDoRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TodoController extends Controller
{
    // Laravelは、constructorに宣言した型を自動でnewして入れてくれる（DIが簡単にできる）
    public function __construct(
        private ToDoRepository $toDoRepository,
        private ToDoStoreUseCase $toDoStoreUseCase,
        private ToDoShowUseCase $toDoShowUseCase,
        private ToDoUpdateUseCase $toDoUpdateUseCase,
    ) {}

    /**
     * ログインユーザーのToDo一覧を表示します。
     */
    public function index(Request $request): View
    {
        $todos = $this->toDoRepository->getTodos($request->user()->id);

        return view('top', compact('todos'));
    }

    /**
     * ログインユーザーの完了済みToDo一覧を表示します。
     */
    public function completed(Request $request): View
    {
        $todos = $this->toDoRepository->getCompletedTodos($request->user()->id);

        return view('todos.completed', compact('todos'));
    }

    /**
     * 入力された内容でToDoを追加します。
     */
    public function store(TodoRequest $request): RedirectResponse
    {
        // $toDoStoreUseCase = new ToDoStoreUseCase();
        // $toDoStoreUseCase = new ToDoStoreUseCase($this->toDoRepository);  // これでも動くが、下で書く
        // $toDoStoreUseCase = app(ToDoStoreUseCase::class);  // app()内のclassのconstructorで定義してるクラスがあったらnewしてくれる（依存すべて）. 今回は new ToDoStoreUseCase($this->toDoRepository); と同じことをしてくれる
        $this->toDoStoreUseCase->execute($request->validated(), $request->user()->id);

        return redirect()
            ->route('top')
            ->with('success', 'ToDoを追加しました。');
    }

    /**
     * 指定したToDoの詳細を表示します。
     */
    public function show(Request $request, int $todoId): View
    {
        // $todo = $this->toDoRepository->getTodo($request->user()->id, $todoId);
        $todo = $this->toDoShowUseCase->execute($request->user()->id, $todoId);

        return view('todos.show', compact('todo'));
    }

    /**
     * ToDoの編集画面を表示します。
     */
    public function edit(Request $request, int $todoId): View|RedirectResponse
    {
        $todo = $this->getTodo($request->user()->id, $todoId);

        // 完了済みのToDoは編集画面を表示せず、詳細画面へ戻します。
        if ($todo->isCompleted()) {
            return redirect()
                ->route('todos.show', ['todoId' => $todo->id])
                ->with('error', '完了済みのToDoは編集できません。');
        }

        return view('todos.edit', compact('todo'));
    }

    /**
     * 編集された内容でToDoを更新します。
     */
    public function update(TodoRequest $request, int $todoId): RedirectResponse
    {
        // $userId = $request->user()->id;
        // $todo = $this->getTodo($userId, $todoId);

        // // URLを直接操作された場合も、完了済みのToDoは更新しません。
        // if ($todo->isCompleted()) {
        //     return redirect()
        //         ->route('todos.show', ['todoId' => $todo->id])
        //         ->with('error', '完了済みのToDoは編集できません。');
        // }

        // $todoEntity = new ToDoEntity(...$request->validated(), id: $todoId, user_id: $userId);
        // $this->toDoRepository->update($todoEntity);

        $validated = $request->validated();    
        try {
            $this->toDoUpdateUseCase->execute($request->user()->id, $todoId, $validated['title'], $validated['body'], $validated['due_date']);
        } catch (ToDoAlreadyCompletedException) {
            return redirect()
                ->route('todos.show', ['todoId' => $todoId])
                ->with('error', '完了済みのToDoは編集できません。');
        }

        return redirect()
            ->route('todos.show', ['todoId' => $todoId])
            ->with('success', 'ToDoを更新しました。');
    }

    /**
     * ToDoを完了状態にします。
     */
    public function complete(Request $request, int $todoId): RedirectResponse
    {
        $userId = $request->user()->id;
        $todo = $this->getTodo($userId, $todoId);

        // 完了日時を上書きしないため、完了済みの場合はsave()を呼びません。
        if ($todo->isCompleted()) {
            return redirect()
                ->route('todos.show', ['todoId' => $todo->id])
                ->with('error', 'このToDoはすでに完了しています。');
        }

        $this->toDoRepository->complete($userId, $todoId);

        return redirect()
            ->route('todos.show', ['todoId' => $todo->id])
            ->with('success', 'ToDoを完了しました。');
    }

    /**
     * 指定したToDoを削除します。
     */
    public function destroy(Request $request, int $todoId): RedirectResponse
    {
        $userId = $request->user()->id;
        $this->toDoRepository->delete($userId, $todoId);

        return redirect()
            ->route('top')
            ->with('success', 'ToDoを削除しました。');
    }

    /**
     * 指定したユーザーのToDoを1件取得します。
     *
     * URLのIDだけで検索すると、他のユーザーのToDoも取得できてしまいます。
     * ログインユーザーのIDでも絞り込み、見つからない場合は404を返します。
     */
    private function getTodo(int $userId, int $todoId): ToDoEntity
    {
        $todo = $this->toDoRepository->getTodo($userId, $todoId);
        return $todo;
    }
}
