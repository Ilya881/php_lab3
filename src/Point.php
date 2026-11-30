<?php
namespace App;

class Point
{
    public function __construct(private float $x, private float $y) {}

    public function moveX(float $dx): void { $this->x += $dx; }
    public function moveY(float $dy): void { $this->y += $dy; }
    
    public function getX(): float { return $this->x; }
    public function getY(): float { return $this->y; }
    
    public function __toString(): string { return "Точка ({$this->x}; {$this->y})"; }
}