<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Entities\ToDo as ToDoEntity;
use App\UseCases\Repositories\ToDoRepositoryInterface;
use App\UseCases\ToDoDeleteUseCase;
use PHPUnit\Framework\TestCase;

class TodoDeleteUseCaseTest extends TestCase {

    public function test_ToDoをdeleteするとrepositoryのdeleteが呼ばれる(): void {
        $mock = $this->createMock(ToDoRepositoryInterface::class);

        $mock->expects($this->once())
            ->method('delete')
            ->with(456, 123);

        $useCase = new ToDoDeleteUseCase($mock);
        $useCase->execute(userId: 456, todoId: 123);
    }
}
