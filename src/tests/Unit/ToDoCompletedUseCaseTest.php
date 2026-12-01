<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Entities\ToDo as ToDoEntity;
use App\UseCases\Repositories\ToDoRepositoryInterface;
use App\UseCases\ToDoCompletedUseCase;
use PHPUnit\Framework\TestCase;

class TodoCompletedUseCaseTest extends TestCase {

    public function test_完了済みのtodo一覧が返る(): void {
        $mock = $this->createMock(ToDoRepositoryInterface::class);

        $todoEntities = [
            new ToDoEntity(id: 123, user_id: 456, title: "title", body: "body", due_date: "2026-03-01", created_at: "2026-01-01", updated_at: "2026-02-01", completed_at: "2026-04-01"),
            new ToDoEntity(id: 987, user_id: 456, title: "title 987", body: "body 987", due_date: "2027-03-01", created_at: "2027-01-01", updated_at: "2027-02-01", completed_at: "2027-04-01"),
        ];
        $mock->method('getCompletedTodos')
            ->with(456)
            ->willReturn($todoEntities);

        $useCase = new ToDoCompletedUseCase($mock);
        $todos = $useCase->execute(userId: 456);
        $this->assertSame($todoEntities, $todos);
    }
}
