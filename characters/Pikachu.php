<?php

class Pikachu extends Character
{
    public function __construct()
    {
        parent::__construct(
            Colors::YELLOW . Colors::BOLD . 'Pikachu' . Colors::RESET,
            85, 28, 8, 100,
            'Thunderbolt'
        );
    }

    public function specialAbility(Character $enemy): array
    {
        $cost = 20;
        if ($this->energy < $cost) {
            throw new InsufficientPowerException("Energia insuficiente para Thunderbolt!");
        }
        $this->energy -= $cost;
        $damage = 45;
        $enemy->takeDamage($damage);
        return [
            'msg'   => Colors::YELLOW . 'Pikachu disparou THUNDERBOLT!' . Colors::RESET,
            'value' => $damage,
            'type'  => 'damage',
        ];
    }
}
