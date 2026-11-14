<?php
declare(strict_types=1);

namespace App\UseCases;

use App\Models\Todo;
use App\Repositories\ToDo as ToDoRepository;
use App\Entities\ToDo as ToDoEntity;

class ToDoStoreUseCase {
    private ToDoRepository $toDoRepository;
    public function __construct() {
        $this->toDoRepository = new ToDoRepository();
    }

    // 実行のエントリーポイントの命名例
    // public function handle() {}
    // public function execute() {}
    // public function __invoke() {}  // インスタンス名() で実行できる
    public function execute(array $data, int $user_id) {

        $todoEntity = new ToDoEntity(...$data, user_id: $user_id);
        $this->toDoRepository->insert($todoEntity);

        // $todo = new Todo;

        // // validated()を使うと、Form Requestで確認済みの値だけを取得できます。
        // $todo->fill($data);

        // // user_idはフォームから受け取らず、ログインユーザーのIDを設定します。
        // // これにより、別のユーザーのToDoとして登録されることを防ぎます。
        // $todo->user_id = $user_id;
        // $todo->save();
    }
}