<?php
declare(strict_types=1);

namespace App\Entities;

readonly class ToDo {
    public ?string $due_date_string;
    public ?string $completed_at_string;
    
    public function __construct(
        public int $user_id,
        public string $title,
        public ?int $id = null,
        public ?string $body = null,
        public ?string $due_date = null,
        public ?string $completed_at = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
    ) {
        if (null !== $this->due_date) {
            $this->due_date_string = new \DateTime($this->due_date)->format('Y-m-d');
        } else {
            $this->due_date_string = null;
        }
        if (null !== $this->completed_at) {
            $this->completed_at_string = new \DateTime($this->completed_at)->format('Y-m-d H:i:s');
        } else {
            $this->completed_at_string = null;
        }
    }

    public function isCompleted(): bool {
        return $this->completed_at !== null;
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