<?php

class Charizard extends Character
{
    public function __construct()
    {
        parent::__construct(
            Colors::ORANGE . Colors::BOLD . 'Charizard' . Colors::RESET,
            120, 30, 10, 100,
            'Fire Blast'
        );
    }

    public function specialAbility(Character $enemy): array
    {
        $cost = 30;
        if ($this->energy < $cost) {
            throw new InsufficientPowerException("Energia insuficiente para Fire Blast!");
        }
        $this->energy -= $cost;
        $damage = 50;
        $enemy->takeDamage($damage);
        return [
            'msg'   => Colors::ORANGE . 'Charizard lançou FIRE BLAST!' . Colors::RESET,
            'value' => $damage,
            'type'  => 'damage',
        ];
    }
}
