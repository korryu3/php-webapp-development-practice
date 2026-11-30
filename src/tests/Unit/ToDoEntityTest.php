<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Entities\ToDo as ToDoEntity;
use PHPUnit\Framework\TestCase;

class ToDoEntityTest extends TestCase {
    public function test_not_completed(): void {
        $toDoEntity = new ToDoEntity(user_id: 1, title: "title");

        $this->assertSame(false, $toDoEntity->isCompleted());
    }

    public function test_is_completed(): void {
        $toDoEntity = new ToDoEntity(user_id: 1, title: "title", completed_at: "2026-01-01");

        $this->assertSame(true, $toDoEntity->isCompleted());
    }

    public function test_due_date_string_null_if_due_date_null(): void {
        $toDoEntity = new ToDoEntity(user_id: 456, title: "title");
        $this->assertSame(null, $toDoEntity->due_date);
        $this->assertSame(null, $toDoEntity->due_date_string);
    }

    public function test_completed_at_string_null_if_completed_at_null(): void {
        $toDoEntity = new ToDoEntity(user_id: 456, title: "title");
        $this->assertSame(null, $toDoEntity->completed_at);
        $this->assertSame(null, $toDoEntity->completed_at_string);
    }
}
