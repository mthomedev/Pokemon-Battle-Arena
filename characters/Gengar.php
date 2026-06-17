<?php

class Gengar extends Character
{
    public function __construct()
    {
        parent::__construct(
            'Gengar',
            90, 25, 8, 100,
            'Shadow Ball'
        );
    }

    public function specialAbility(Character $enemy): AbilityResult
    {
        $cost = 25;
        if ($this->energy < $cost) {
            throw new InsufficientPowerException('Not enough energy for Shadow Ball!');
        }
        $this->energy -= $cost;
        $damage = 40;
        $enemy->takeDamage($damage);

        return new AbilityResult($this->specialName, AbilityType::Damage, $damage);
    }
}
