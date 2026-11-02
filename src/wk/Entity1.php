<?php
declare(strict_types=1);

readonly class TodoEntity {
    public function __construct(
        public int $user_id,
        public string $title,
        public ?string $body = null,  // ?  null許可
        public ?string $due_date = null,
        public ?string $completed_at = null,
    ) {}
}

$todo = new TodoEntity(user_id: 123, title: "title");
var_dump($todo->title, $todo->body);

// ----

$params = [
    'title' => 'title',
    'user_id' => 456,
    'due_date' => '2026-10-11 11:22:33',
];

$todo2 = new TodoEntity(...$params);  // 配列の展開
var_dump($todo2->title, $todo2->body, $todo2->due_date);
