<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Entities\ToDo as ToDoEntity;
use App\Entities\ToDoAlreadyCompletedException;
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

    public function test_edit_not_completed_todo(): void {
        $toDoEntity = new ToDoEntity(id: 123, user_id: 456, title: "title", created_at: "2026-01-01", updated_at: "2026-02-01");
        $toDoEntity->edit(title: "edit title", body: "add body", due_date: "2026-03-01");

        $this->assertSame(123, $toDoEntity->id);
        $this->assertSame(456, $toDoEntity->user_id);
        $this->assertSame("edit title", $toDoEntity->title);
        $this->assertSame("add body", $toDoEntity->body);
        $this->assertSame("2026-03-01", $toDoEntity->due_date);
        $this->assertSame("2026-03-01", $toDoEntity->due_date_string);
        $this->assertSame(null, $toDoEntity->completed_at);
        $this->assertSame("2026-01-01", $toDoEntity->created_at);
        $this->assertSame("2026-02-01", $toDoEntity->updated_at);
    }

    public function test_edit_not_completed_todo_body_empty(): void {
        $toDoEntity = new ToDoEntity(id: 123, user_id: 456, title: "title", body: "body", created_at: "2026-01-01", updated_at: "2026-02-01");
        $toDoEntity->edit(title: "edit title", body: null, due_date: null);

        $this->assertSame(123, $toDoEntity->id);
        $this->assertSame(456, $toDoEntity->user_id);
        $this->assertSame("edit title", $toDoEntity->title);
        $this->assertSame(null, $toDoEntity->body);
        $this->assertSame(null, $toDoEntity->due_date);
        $this->assertSame(null, $toDoEntity->due_date_string);
        $this->assertSame(null, $toDoEntity->completed_at);
        $this->assertSame("2026-01-01", $toDoEntity->created_at);
        $this->assertSame("2026-02-01", $toDoEntity->updated_at);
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

    public function test_edit_completed_todo_throw_ToDoAlreadyCompletedException(): void {
        $toDoEntity = new ToDoEntity(id: 123, user_id: 456, title: "title", body: "body", due_date: "2026-03-01", created_at: "2026-01-01", updated_at: "2026-02-01", completed_at: "2026-02-02");

        try {
            $toDoEntity->edit(title: "edit title", body: "edit body", due_date: "2026-04-01");
            $this->fail("ToDoAlreadyCompletedExceptionが呼ばれていません");
        } catch (ToDoAlreadyCompletedException) {
            // 例外なら期待通り
        }

        $this->assertSame(123, $toDoEntity->id);
        $this->assertSame(456, $toDoEntity->user_id);
        $this->assertSame("title", $toDoEntity->title);
        $this->assertSame("body", $toDoEntity->body);
        $this->assertSame("2026-03-01", $toDoEntity->due_date);
        $this->assertSame("2026-03-01", $toDoEntity->due_date_string);
        $this->assertSame("2026-02-02", $toDoEntity->completed_at);
        $this->assertSame("2026-01-01", $toDoEntity->created_at);
        $this->assertSame("2026-02-01", $toDoEntity->updated_at);
    }

    public function test_未完了のtoDoをcompleteにすると、渡されたcompleted_atで更新され、それ以外の値が変わっていない(): void {
        $toDoEntity = new ToDoEntity(id: 123, user_id: 456, title: "title", body: "body", due_date: "2026-03-01", created_at: "2026-01-01", updated_at: "2026-02-01");
        $toDoEntity->complete("2026-04-01");

        $this->assertSame(123, $toDoEntity->id);
        $this->assertSame(456, $toDoEntity->user_id);
        $this->assertSame("title", $toDoEntity->title);
        $this->assertSame("body", $toDoEntity->body);
        $this->assertSame("2026-03-01", $toDoEntity->due_date);
        $this->assertSame("2026-03-01", $toDoEntity->due_date_string);
        $this->assertSame("2026-04-01", $toDoEntity->completed_at);
        $this->assertSame("2026-04-01 00:00:00", $toDoEntity->completed_at_string);
        $this->assertSame("2026-01-01", $toDoEntity->created_at);
        $this->assertSame("2026-02-01", $toDoEntity->updated_at);        
    }

    public function test_完了済みのtoDoをcompleteにすると、ToDoAlreadyCompletedの例外が出て、内部値が変わっていない(): void {
        $toDoEntity = new ToDoEntity(id: 123, user_id: 456, title: "title", body: "body", due_date: "2026-03-01", created_at: "2026-01-01", updated_at: "2026-02-01", completed_at: "2026-04-01");

        try {
            $toDoEntity->complete("2026-04-02");
            $this->fail("完了済みのToDoはcompleteできない");
        } catch (ToDoAlreadyCompletedException) {
            // 例外が出るのは想定内
        }

        $this->assertSame(123, $toDoEntity->id);
        $this->assertSame(456, $toDoEntity->user_id);
        $this->assertSame("title", $toDoEntity->title);
        $this->assertSame("body", $toDoEntity->body);
        $this->assertSame("2026-03-01", $toDoEntity->due_date);
        $this->assertSame("2026-03-01", $toDoEntity->due_date_string);
        $this->assertSame("2026-04-01", $toDoEntity->completed_at);
        $this->assertSame("2026-04-01 00:00:00", $toDoEntity->completed_at_string);
        $this->assertSame("2026-01-01", $toDoEntity->created_at);
        $this->assertSame("2026-02-01", $toDoEntity->updated_at);
    }
}
