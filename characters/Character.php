<?php

/**
 * Base class for all playable characters.
 */
abstract class Character
{
    protected string $name;
    protected int $hp;
    protected int $attackPower;
    protected int $defensePower;
    protected int $energy;
    protected int $maxHp;
    protected int $maxEnergy;
    protected string $specialName;

    protected bool $defending = false;

    public function __construct(
        string $name,
        int $hp,
        int $attackPower,
        int $defensePower,
        int $energy,
        string $specialName = 'Special'
    ) {
        $this->name         = $name;
        $this->hp           = $hp;
        $this->attackPower  = $attackPower;
        $this->defensePower = $defensePower;
        $this->energy       = $energy;
        $this->maxHp        = $hp;
        $this->maxEnergy    = $energy;
        $this->specialName  = $specialName;
    }

    public function attack(Character $enemy): int
    {
        $damage = max(0, $this->attackPower - $enemy->getDefense());
        $enemy->takeDamage($damage);
        return $damage;
    }

    public function defend(): void
    {
        $this->defending = true;
    }

    public function takeDamage(int $damage): int
    {
        if ($this->defending) {
            $damage = max(0, $damage - 10);
            $this->defending = false;
        }
        $before   = $this->hp;
        $this->hp = max(0, $this->hp - $damage);
        return $before - $this->hp; // actual damage applied
    }

    public function isAlive(): bool     { return $this->hp > 0; }
    public function getName(): string   { return $this->name; }
    public function getHp(): int        { return $this->hp; }
    public function getEnergy(): int    { return $this->energy; }
    public function getMaxHp(): int     { return $this->maxHp; }
    public function getMaxEnergy(): int { return $this->maxEnergy; }
    public function getAttack(): int    { return $this->attackPower; }
    public function getDefense(): int   { return $this->defensePower; }
    public function getSpecialName(): string { return $this->specialName; }
    public function isDefending(): bool { return $this->defending; }

    public function recoverEnergy(int $amount): void
    {
        $this->energy = min($this->maxEnergy, $this->energy + $amount);
    }

    public function heal(int $amount): void
    {
        $this->hp = min($this->maxHp, $this->hp + $amount);
    }

    abstract public function specialAbility(Character $enemy): AbilityResult;
}
