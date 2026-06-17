<?php

class Charizard extends Character
{
    public function __construct()
    {
        parent::__construct(
            'Charizard',
            120, 30, 10, 100,
            'Fire Blast'
        );
    }

    public function specialAbility(Character $enemy): AbilityResult
    {
        $cost = 30;
        if ($this->energy < $cost) {
            throw new InsufficientPowerException('Not enough energy for Fire Blast!');
        }
        $this->energy -= $cost;
        $damage = 50;
        $enemy->takeDamage($damage);

        return new AbilityResult($this->specialName, AbilityType::Damage, $damage);
    }
}
