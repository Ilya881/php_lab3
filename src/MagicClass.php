<?php
namespace App;

class MagicClass
{
    private array $data = [];

    public function __construct() { echo "Вызван метод __construct<br>"; }
    public function __destruct() { echo "Вызван метод __destruct<br>"; }
    public function __get($name) { echo "Вызван метод __get для '$name'<br>"; return $this->data[$name] ?? null; }
    public function __set($name, $value) { echo "Вызван метод __set для '$name'<br>"; $this->data[$name] = $value; }
    public function __isset($name) { echo "Вызван метод __isset для '$name'<br>"; return isset($this->data[$name]); }
    public function __unset($name) { echo "Вызван метод __unset для '$name'<br>"; unset($this->data[$name]); }
    public function __call($name, $arguments) { echo "Вызван метод __call ('$name')<br>"; }
    public static function __callStatic($name, $arguments) { echo "Вызван метод __callStatic ('$name')<br>"; }
    public function __toString(): string { return "Вызван метод __toString<br>"; }
    public function __invoke($x) { echo "Вызван метод __invoke с параметром $x<br>"; }
    public function __clone() { echo "Вызван метод __clone<br>"; }
    public function __serialize(): array { echo "Вызван метод __serialize<br>"; return []; }
    public function __unserialize(array $data): void { echo "Вызван метод __unserialize<br>"; }
    public function __debugInfo() { echo "Вызван метод __debugInfo<br>"; return []; }
}