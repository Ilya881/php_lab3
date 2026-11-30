<?php
require 'vendor/autoload.php';

use App\MagicClass;
use App\Point;
use App\Vector;

echo "<h3>1. Демонстрация магических методов</h3>";
$magic = new MagicClass();
$magic->someProperty = 'value';
$test = $magic->someProperty;
isset($magic->someProperty);
unset($magic->someProperty);
$magic->someMethod();
MagicClass::someStaticMethod();
echo $magic;
$magic(5);
$magicClone = clone $magic;
serialize($magic);
unserialize(serialize($magic));
var_dump($magic);
unset($magic);

echo "<h3>2. Демонстрация геометрии</h3>";

$t1 = new Point(10, 20);
echo "Создана: $t1<br>";

$v1 = new Vector(3, 4);
$v2 = new Vector(0, 0);
$v3 = new Vector(-4, 3);

echo "Создан V1: $v1<br>";
echo "Создан V2: $v2<br>";
echo "Создан V3: $v3<br><br>";

echo "Длина V1: " . $v1->length() . "<br>";
echo "Длина V2: " . $v2->length() . "<br>";
echo "Длина V3: " . $v3->length() . "<br><br>";

echo "V2 является нулевым? " . ($v2->isZero() ? 'Да' : 'Нет') . "<br><br>";
echo "Векторы V1 и V3 перпендикулярны? " . ($v1->isPerpendicularTo($v3) ? 'Да' : 'Нет') . "<br><br>";

$t1->moveX($v1->getX());
$t1->moveY($v1->getY());
echo "Координаты T1 после переноса на V1: $t1<br>";