<?php
declare(strict_types=1);

readonly class EmailValueObject {
    public function __construct(
      public string $email,
    ) {
        // validation
        // インスタンスが作成される時点で、無効なメアドは作られない
        // だから、「このemailアドレスは検証されているだろう」と判断できる
        if (false === filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("無効なメアドです");
        }
    }
}

$email = new EmailValueObject("hoge@hoge.com");
var_dump($email->email);
