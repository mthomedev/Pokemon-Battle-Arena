<?php

class Greninja extends Character
{
    public function __construct()
    {
        parent::__construct(
            Colors::BLUE . Colors::BOLD . 'Greninja' . Colors::RESET,
            100, 22, 12, 100,
            'Water Shuriken'
        );
    }

    public function specialAbility(Character $enemy): array
    {
        $cost = 20;
        if ($this->energy < $cost) {
            throw new InsufficientPowerException("Energia insuficiente para Water Shuriken!");
        }
        $this->energy -= $cost;
        $damage = 35;
        $enemy->takeDamage($damage);
        return [
            'msg'   => Colors::BLUE . 'Greninja arremessou WATER SHURIKEN!' . Colors::RESET,
            'value' => $damage,
            'type'  => 'damage',
        ];
    }
}
