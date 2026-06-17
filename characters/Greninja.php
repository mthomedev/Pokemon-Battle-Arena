<?php

class Greninja extends Character
{
    public function __construct()
    {
        parent::__construct(
            'Greninja',
            100, 22, 12, 100,
            'Water Shuriken'
        );
    }

    public function specialAbility(Character $enemy): AbilityResult
    {
        $cost = 20;
        if ($this->energy < $cost) {
            throw new InsufficientPowerException('Not enough energy for Water Shuriken!');
        }
        $this->energy -= $cost;
        $damage = 35;
        $enemy->takeDamage($damage);

        return new AbilityResult($this->specialName, AbilityType::Damage, $damage);
    }
}
