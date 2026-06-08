<?php

class Gengar extends Character
{
    public function __construct()
    {
        parent::__construct(
            Colors::PURPLE . Colors::BOLD . 'Gengar' . Colors::RESET,
            90, 25, 8, 100,
            'Shadow Ball'
        );
    }

    public function specialAbility(Character $enemy): array
    {
        $cost = 25;
        if ($this->energy < $cost) {
            throw new InsufficientPowerException("Energia insuficiente para Shadow Ball!");
        }
        $this->energy -= $cost;
        $damage = 40;
        $enemy->takeDamage($damage);
        return [
            'msg'   => Colors::PURPLE . 'Gengar invocou SHADOW BALL!' . Colors::RESET,
            'value' => $damage,
            'type'  => 'damage',
        ];
    }
}
