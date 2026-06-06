<?php
class User
{
    public string $name;
    public int $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce(): string
    {
        return "こんにちは、私は" . $this->name . "です。年齢は" . $this->age . "歳です。<br>";
    }

    public function age(): string
    {
        if ($this->age >= 18) {
            return $this->name . "さんは成人です。<br>";
        } else {
            return $this->name . "さんは未成年です。<br>";
        }
    }
}

$user1 = new User("田中太郎", 25);
$user2 = new User("佐藤花子", 17);
$user3 = new User("鈴木一郎", 30);

echo "<h2>ユーザー管理プログラム</h2>";
echo "<h3>自己紹介</h3>";
echo $user1->introduce();
echo $user2->introduce();
echo $user3->introduce();

echo "<h3>成人判定</h3>";
echo $user1->age();
echo $user2->age();
echo $user3->age();