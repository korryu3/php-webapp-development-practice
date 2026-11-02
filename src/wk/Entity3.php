<?php
declare(strict_types=1);

class TodoEntity {
    private array $data;
    private CONST PARAMS = [
        "user_id" => "int",
        "title" => "string",
        "body" => "string",
    ];
    public function __construct(array $data) {
        foreach ($data as $k => $v) {
            if (false === isset($this::PARAMS[$k])) {
                throw new Exception("存在しないカラム名: {$k}");
            }
            // 本来は型チェックとかする
            $this->data[$k] = $v;
        }
    }

    // getのマジックメソッド（全部にgetterつけなくていい）
    public function __get($name): mixed {
        if (false === isset($this::PARAMS[$name])) {
            throw new Exception("存在しないカラム名: {$name}");
        }
        return $this->data[$name] ?? null;
    }
}


$todo = new TodoEntity(["user_id" => 123, "title" => "title"]);
var_dump($todo->title, $todo->body);
