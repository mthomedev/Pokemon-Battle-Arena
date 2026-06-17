<?php

/**
 * Battle controller.
 *
 * Game only orchestrates turns and battle rules. It never echoes raw
 * formatted output and never reads STDIN directly — both concerns are
 * delegated to View, keeping the controller free of presentation logic.
 */
class Game
{
    private Character $player1;
    private Character $player2;
    private array     $battleLog = [];

    private const ENERGY_REGEN = 10;

    public function __construct(Character $player1, Character $player2)
    {
        $this->player1 = $player1;
        $this->player2 = $player2;
    }

    private function addLog(string $entry): void
    {
        $this->battleLog[] = $entry;
        if (count($this->battleLog) > 4) {
            array_shift($this->battleLog);
        }
    }

    public function start(): void
    {
        $turn = 1;

        while ($this->player1->isAlive() && $this->player2->isAlive()) {
            $this->playTurn($this->player1, $this->player2, $turn);
            if (!$this->player2->isAlive()) break;

            $this->playTurn($this->player2, $this->player1, $turn);

            $this->player1->recoverEnergy(self::ENERGY_REGEN);
            $this->player2->recoverEnergy(self::ENERGY_REGEN);

            $turn++;
        }

        $winner = $this->player1->isAlive() ? $this->player1 : $this->player2;
        Animation::victory($winner);
    }

    private function playTurn(Character $current, Character $enemy, int $turn): void
    {
        View::statusPanel($current, $enemy, $turn, $this->battleLog);

        while (true) {
            $option = View::actionMenu($current);

            try {
                switch ($option) {
                    case '1':
                        $damage = $current->attack($enemy);
                        $msg    = $current->getName() . ' attacked ' . $enemy->getName() . '!';
                        $this->addLog($msg);
                        Animation::attack(
                            Colors::WHITE . Colors::BOLD . '⚔ ' . View::coloredName($current)
                                . ' attacked ' . View::coloredName($enemy) . '!' . Colors::RESET,
                            $damage,
                            AbilityType::Damage
                        );
                        return;

                    case '2':
                        $current->defend();
                        $this->addLog($current->getName() . ' is now defending.');
                        Animation::defend($current);
                        return;

                    case '3':
                        $result = $current->specialAbility($enemy);
                        $this->addLog(
                            sprintf('%s used %s!', $current->getName(), $result->abilityName)
                        );
                        Animation::attack(
                            sprintf(
                                '%s used %s!',
                                View::coloredName($current),
                                strtoupper($result->abilityName)
                            ),
                            $result->value,
                            $result->type
                        );
                        return;

                    case '0':
                        echo View::quitMessage();
                        exit;

                    default:
                        View::invalidOption();
                }
            } catch (InsufficientPowerException $e) {
                View::insufficientPower($e->getMessage());
            }
        }
    }
}
