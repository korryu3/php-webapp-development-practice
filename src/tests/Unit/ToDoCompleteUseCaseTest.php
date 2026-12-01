<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Entities\ToDo as ToDoEntity;
use App\UseCases\Repositories\ToDoRepositoryInterface;
use App\Entities\ToDoAlreadyCompletedException;
use App\UseCases\ToDoCompleteUseCase;
use PHPUnit\Framework\TestCase;

class TodoCompleteUseCaseTest extends TestCase {
    public function test_未完了のToDoをcompleteするとcompleteされたentityがrepositoryのupdateに渡る(): void {
        $mock = $this->createMock(ToDoRepositoryInterface::class);
        $mock->method('getTodo')
            ->with(456, 123)
            ->willReturn(new ToDoEntity(id: 123, user_id: 456, title: "title", body: "body", due_date: "2026-03-01", created_at: "2026-01-01", updated_at: "2026-02-01"));

        $mock->expects($this->once())
            ->method('update')
            ->with(new ToDoEntity(id: 123, user_id: 456, title: "title", body: "body", due_date: "2026-03-01", created_at: "2026-01-01", updated_at: "2026-02-01", completed_at: "2026-04-01"));

        $useCase = new ToDoCompleteUseCase($mock);
        $useCase->execute(userId: 456, todoId: 123, completed_at: "2026-04-01");
    }

    public function test_完了済みのToDoをcompleteするとToDoAlreadyCompletedExceptionが呼ばれ、Repositoryのupdateが呼ばれない(): void {
        $mock = $this->createMock(ToDoRepositoryInterface::class);
        $mock->method('getTodo')
            ->with(456, 123)
            ->willReturn(new ToDoEntity(id: 123, user_id: 456, title: "title", body: "body", due_date: "2026-03-01", created_at: "2026-01-01", updated_at: "2026-02-01", completed_at: "2026-04-01"));

        $mock->expects($this->never())
            ->method('update');

        $this->expectException(ToDoAlreadyCompletedException::class);

        $useCase = new ToDoCompleteUseCase($mock);
        $useCase->execute(userId: 456, todoId: 123, completed_at: "2026-04-02");            
    }
}
