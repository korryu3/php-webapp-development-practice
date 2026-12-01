<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Entities\ToDo as ToDoEntity;
use App\UseCases\Repositories\ToDoRepositoryInterface;
use App\UseCases\ToDoShowUseCase;
use PHPUnit\Framework\TestCase;

class TodoShowUseCaseTest extends TestCase {

    // mockをつかったtest。
    // mockは、stubに加えて、methodの呼び出し回数や想定する引数が入ってるかなど、メソッドの呼び出し方を検証する
    // 厳密にはSpyに分類される
    public function test_get_todo_mock(): void {
        $testDatum = [
            "id" => 65,
            "user_id" => 987,
            "title" => "mock title",
            "body" => "mock body",
            "completed_at" => null,
        ];

        $mock = $this->createMock(ToDoRepositoryInterface::class);
        // $mock = $this->createMock(ToDoInterface::class);  // これでも作成可能
        // var_dump($mocok::class);  // 一時インスタンスが作られる

        // 期待する動作の定義
        $mock->method('getTodo')
            ->willReturn(new ToDoEntity(...$testDatum));
        $mock->expects($this->once())  // 指定した一度だけ呼ばれることを期待
            ->method('getTodo');

        $useCase = new ToDoShowUseCase($mock);

        $r = $useCase->execute(1, 2);
        // var_dump($r);  // entityが返ってくる！

        foreach ($testDatum as $k => $v) {
            $this->assertSame($r->$k, $v);
        }
    }

    // stubをつかったtest。普通はこっちをつかう。実体を伴ったclassを擬似化する
    public function test_get_todo_stub(): void {
        $testDatum = [
            "id" => 36,
            "user_id" => 789,
            "title" => "stub title",
            "body" => "stub body",
            "completed_at" => null,
        ];
        
        $stub = $this->createStub(ToDoRepositoryInterface::class);
        // $stub = $this->createStub(ToDoInterface::class);  // これでも作れるw
        // var_dump($stub::class);  // 一時インスタンスが作られる

        // 期待する動作の定義
        $stub->method('getTodo')
            ->willReturn(new ToDoEntity(...$testDatum));

        $useCase = new ToDoShowUseCase($stub);

        $r = $useCase->execute(1, 2);
        // var_dump($r);  // entityが返ってくる！

        foreach ($testDatum as $k => $v) {
            $this->assertSame($r->$k, $v);
        }
    }


    // 外でRepositoryを実装する形で定義したToDoのFake classを使ったテスト。ただ、あまり使わない
    public function test_get_todo(): void {

        $toDoFake = new FakeToDoRepository();
        $useCase = new ToDoShowUseCase($toDoFake);

        $r = $useCase->execute(1, 2);
        // var_dump($r);

        foreach ($toDoFake->getToDoDatum() as $k => $v) {
            $this->assertSame($r->$k, $v);
        }
    }
}
