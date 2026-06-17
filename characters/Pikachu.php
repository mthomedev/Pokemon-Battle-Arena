<?php

class Pikachu extends Character
{
    public function __construct()
    {
        parent::__construct(
            'Pikachu',
            85, 28, 8, 100,
            'Thunderbolt'
        );
    }

    public function specialAbility(Character $enemy): AbilityResult
    {
        $cost = 20;
        if ($this->energy < $cost) {
            throw new InsufficientPowerException('Not enough energy for Thunderbolt!');
        }
        $this->energy -= $cost;
        $damage = 45;
        $enemy->takeDamage($damage);

        return new AbilityResult($this->specialName, AbilityType::Damage, $damage);
    }
}
