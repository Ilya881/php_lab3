<?php
namespace App;

class Vector
{
    public function __construct(private float $x, private float $y) {}

    public function getX(): float { return $this->x; }
    public function getY(): float { return $this->y; }

    public function length(): float 
    {
        return sqrt($this->x ** 2 + $this->y ** 2);
    }

    public function isZero(): bool 
    {
        return $this->x == 0 && $this->y == 0;
    }

    public function isPerpendicularTo(Vector $other): bool 
    {
        return ($this->x * $other->getX() + $this->y * $other->getY()) == 0;
    }
    
    public function __toString(): string { return "Вектор ({$this->x}; {$this->y})"; }
}