<?php
declare(strict_types=1);

namespace App\Entities;

class ToDo {
    public function __construct(
        public private(set) int $user_id,
        public private(set) string $title,
        public private(set) ?int $id = null,
        public private(set) ?string $body = null,
        public private(set) ?string $due_date = null,
        public private(set) ?string $completed_at = null,
        public private(set) ?string $created_at = null,
        public private(set) ?string $updated_at = null,
    ) {}

    public ?string $due_date_string {
        get {
            if (null !== $this->due_date) {
                return new \DateTime($this->due_date)->format('Y-m-d');
            }
            return null;
        }
    }

    public ?string $completed_at_string {
        get {
            if (null !== $this->completed_at) {
                return new \DateTime($this->completed_at)->format('Y-m-d H:i:s');
            }
            return null;
        }
    }

    public function isCompleted(): bool {
        return $this->completed_at !== null;
    }

    public function canEdit(): bool {
        return !$this->isCompleted();
    }

    public function edit(string $title, ?string $body, ?string $due_date): void {
        if (!$this->canEdit()) {
            throw new ToDoAlreadyCompletedException("完了済みのToDoは編集できません。");
        }
        $this->title = $title;
        $this->body = $body;
        $this->due_date = $due_date;
    }

    public function complete(string $completed_at): void {
        if ($this->isCompleted()) {
            throw new ToDoAlreadyCompletedException("完了済みのToDoは完了にできません。");
        }
        $this->completed_at = $completed_at;
    }

    public function getFillDatum(): array {
        return [
        'title' => $this->title,
        'body' => $this->body,
        'due_date' => $this->due_date,
        'completed_at' => $this->completed_at,
        ];
    }
}