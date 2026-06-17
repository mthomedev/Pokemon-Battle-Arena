<?php

class Venusaur extends Character
{
    public function __construct()
    {
        parent::__construct(
            'Venusaur',
            130, 20, 15, 100,
            'Synthesis'
        );
    }

    public function specialAbility(Character $enemy): AbilityResult
    {
        $cost = 25;
        if ($this->energy < $cost) {
            throw new InsufficientPowerException('Not enough energy for Synthesis!');
        }
        $this->energy -= $cost;
        $heal = 35;
        $this->heal($heal);

        return new AbilityResult($this->specialName, AbilityType::Heal, $heal);
    }
}
