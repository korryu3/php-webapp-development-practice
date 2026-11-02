<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

// $ php artisan test で起動できる
class ExampleTest extends TestCase
{

    // 各テストの初期処理
    protected function setUp(): void {
        echo "初期処理(setUp) \n";
    }
    // 各テストの終了処理
    protected function tearDown(): void {
        echo "終了処理(tearDown) \n";
    }

    // 全体の先頭で1回だけ
    public static function setUpBeforeClass(): void
    {
        echo  __METHOD__ . PHP_EOL;
    }
    // 全体の最後に1回だけ
    public static function tearDownAfterClass(): void
    {
        echo  __METHOD__ . PHP_EOL;
    }
 


    /**
     * A basic test example.
     */
    // phpunitにtestとして認識させるには、test_というprefixが必要
    // もしくは、#[Test]アトリビュートをつける（\PHPUnit\Framework\Attributes\Test）
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }

    public function test_いろいろ(): void {
        $this->assertSame("abc", "abc");
        $this->assertEquals(1, "1");  // ==の比較。基本使うな！
        // $this->assertSame(1, "1");  // ===の比較。なのでエラー出る
        // $this->assertSame(1, "1", "hogera mogera");  // 第3引数に、エラーが出た時のヒントを書ける

        // assertTrue()のこと
        // つまり、基本はassertSameで全部表現できる
        $this->assertSame(true, true);
    }

    #[DataProvider('addDataProvider')]
    public function test_データプロバイダ(int $a, int $b, int $total): void {
        $obj = new Hoge();
        // $this->assertSame($obj->add(1, 2), 3);
        // $this->assertSame($obj->add(5, 5), 10);
        // $this->assertSame($obj->add(5, 5), 10);
        $this->assertSame($obj->add($a, $b), $total);  // dataProviderを使って、複数の値のチェックが簡潔にかける
    }

    public static function addDataProvider(): array {
        echo __METHOD__ , "\n";
        return [
            // 加算数値A, 加算数値B, 合計期待値
            [1, 2, 3],
            [5, 5, 10],
            [12, 34, 46],
        ];
    }
}

class Hoge {
    public function add(int $a, int $b): int {
        return $a + $b;
    }
}
