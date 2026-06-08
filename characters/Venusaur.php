<?php

class Venusaur extends Character
{
    public function __construct()
    {
        parent::__construct(
            Colors::GREEN . Colors::BOLD . 'Venusaur' . Colors::RESET,
            130, 20, 15, 100,
            'Synthesis'
        );
    }

    public function specialAbility(Character $enemy): array
    {
        $cost = 25;
        if ($this->energy < $cost) {
            throw new InsufficientPowerException("Energia insuficiente para Synthesis!");
        }
        $this->energy -= $cost;
        $heal = 35;
        $this->heal($heal);
        return [
            'msg'   => Colors::GREEN . 'Venusaur usou SYNTHESIS!' . Colors::RESET,
            'value' => $heal,
            'type'  => 'heal',
        ];
    }
}
