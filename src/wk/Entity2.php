<?php
declare(strict_types=1);

class TodoEntity {
    public function __construct(
        // 非対称プロパティー (getとsetでプロパティが違う)：PHP8.4
        // get: public, set: private
        public private(set) int $user_id,
        public private(set) string $title,
        public private(set) ?string $body = null,  // ?  null許可
        public private(set) ?string $due_date = null,
        public private(set) ?string $completed_at = null,
    ) {}

    public function setDueDate(): void {
        $this->due_date = date(DATE_ATOM);
    }
}

$todo = new TodoEntity(user_id: 123, title: "title");
var_dump($todo->title, $todo->body, $todo->due_date);

// $todo->due_date = '2026-10-11 11:22:33';  // エラー
$todo->setDueDate();
var_dump($todo->title, $todo->body, $todo->due_date);
