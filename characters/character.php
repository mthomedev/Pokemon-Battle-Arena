<?php

abstract class Character
{
    protected string $name;
    protected string $emoji;
    protected int $hp;
    protected int $attack;
    protected int $defense;
    protected int $energy;
    protected int $maxHp;
    protected int $maxEnergy;
    protected string $specialName;

    protected bool $defending = false;

    public function __construct(
        string $name,
        int $hp,
        int $attack,
        int $defense,
        int $energy,
        string $specialName = 'Especial'
    ) {
        $this->name        = $name;
        $this->hp          = $hp;
        $this->attack      = $attack;
        $this->defense     = $defense;
        $this->energy      = $energy;
        $this->maxHp       = $hp;
        $this->maxEnergy   = $energy;
        $this->specialName = $specialName;
    }

    public function attack(Character $enemy): int
    {
        $damage = max(0, $this->attack - $enemy->defense);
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
        return $before - $this->hp; // dano real aplicado
    }

    public function isAlive(): bool   { return $this->hp > 0; }
    public function getName(): string { return $this->name; }
    public function getHp(): int      { return $this->hp; }
    public function getEnergy(): int  { return $this->energy; }
    public function getMaxHp(): int   { return $this->maxHp; }
    public function getMaxEnergy(): int { return $this->maxEnergy; }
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

    abstract public function specialAbility(Character $enemy): array; // retorna ['msg' => ..., 'value' => ...]
}
