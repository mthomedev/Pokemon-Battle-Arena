<?php

class Game
{
    private Character $player1;
    private Character $player2;
    private array     $battleLog = [];

    private const ENERGY_REGEN   = 10;
    private const BAR_SIZE       = 18;
    private const SPRITE_WIDTH   = 20; // largura visível de cada sprite

    public function __construct(Character $player1, Character $player2)
    {
        $this->player1 = $player1;
        $this->player2 = $player2;
    }

    // ─── Utilitários de exibição ──────────────────────────────────────────────

    private function hpColor(int $current, int $max): string
    {
        $pct = $current / $max;
        return match (true) {
            $pct > 0.50 => Colors::HP_HIGH,
            $pct > 0.25 => Colors::HP_MED,
            default     => Colors::HP_LOW,
        };
    }

    private function makeBar(int $current, int $max, string $fillColor, string $emptyColor = Colors::GRAY): string
    {
        $filled = min(self::BAR_SIZE, (int) round(($current / $max) * self::BAR_SIZE));
        $empty  = self::BAR_SIZE - $filled;
        return $fillColor . str_repeat('█', $filled) . $emptyColor . str_repeat('░', $empty) . Colors::RESET;
    }

    private function hpBar(Character $c): string
    {
        $color = $this->hpColor($c->getHp(), $c->getMaxHp());
        $pct   = (int) round($c->getHp() / $c->getMaxHp() * 100);
        $warn  = $pct < 20 ? Colors::RED . ' ⚠ CRÍTICO' . Colors::RESET : '';
        return $color . 'HP' . Colors::RESET
            . '  ' . $this->makeBar($c->getHp(), $c->getMaxHp(), $color)
            . ' ' . $color . $c->getHp() . '/' . $c->getMaxHp() . Colors::RESET
            . $warn;
    }

    private function enBar(Character $c): string
    {
        return Colors::EN_COLOR . 'EN' . Colors::RESET
            . '  ' . $this->makeBar($c->getEnergy(), $c->getMaxEnergy(), Colors::EN_COLOR)
            . ' ' . Colors::EN_COLOR . $c->getEnergy() . '/' . $c->getMaxEnergy() . Colors::RESET;
    }

    private function divider(string $char = '─', int $width = 52): string
    {
        return Colors::GRAY . str_repeat($char, $width) . Colors::RESET . "\n";
    }

    private function centerText(string $text, int $width = 52): string
    {
        $visible = mb_strlen(Colors::strip($text));
        $pad     = max(0, (int) floor(($width - $visible) / 2));
        return str_repeat(' ', $pad) . $text . "\n";
    }

    // ─── Log de batalha ───────────────────────────────────────────────────────

    private function addLog(string $entry): void
    {
        $this->battleLog[] = $entry;
        if (count($this->battleLog) > 4) {
            array_shift($this->battleLog);
        }
    }

    private function printLog(): void
    {
        if (empty($this->battleLog)) return;
        echo $this->divider('·');
        foreach ($this->battleLog as $entry) {
            echo '  ' . Colors::GRAY . '▸ ' . Colors::RESET . $entry . "\n";
        }
        echo $this->divider('·');
    }

    // ─── Painel de status lado a lado ────────────────────────────────────────

    private function printStatusPanel(Character $active, Character $enemy, int $turn): void
    {
        Colors::clear();

        // Título
        echo "\n";
        echo $this->centerText(
            Colors::YELLOW . Colors::BOLD . '⚔  POKÉMON BATTLE ARENA  ⚔' . Colors::RESET
        );
        echo $this->centerText(Colors::GRAY . "turno {$turn}" . Colors::RESET);
        echo $this->divider('═');

        // Sprites lado a lado
        $sp1 = Sprites::get($active->getName());
        $sp2 = Sprites::get($enemy->getName());
        $rows = max(count($sp1), count($sp2));

        // Cabeçalho dos nomes
        $nameL = '  ' . ' ' . Colors::pad($active->getName(), 22);
        $nameR = ' ' . $enemy->getName();
        echo $nameL . '    ' . $nameR . "\n";

        for ($i = 0; $i < $rows; $i++) {
            $left  = isset($sp1[$i]) ? $sp1[$i] : '';
            $right = isset($sp2[$i]) ? $sp2[$i] : '';

            echo '  ' . Colors::pad($left, self::SPRITE_WIDTH + 2) . '  ' . $right . "\n";
}

        echo "\n";

        // Barras de HP e EN — esquerda (active)
        $hpL = Colors::pad($this->hpBar($active), 46);
        $hpR = $this->hpBar($enemy);
        echo '  ' . $hpL . '  ' . $hpR . "\n";

        $enL = Colors::pad($this->enBar($active), 46);
        $enR = $this->enBar($enemy);
        echo '  ' . $enL . '  ' . $enR . "\n";
            }

    // ─── Animação de ataque ───────────────────────────────────────────────────

    private function animateAttack(string $msg, int $damage, string $type = 'damage'): void
    {
        $frames = ['·', '··', '···', '····', '·····'];

        // Flash da mensagem
        echo "\n";
        foreach ($frames as $frame) {
            echo "\r  " . Colors::GRAY . $frame . Colors::RESET;
            Colors::pause(80);
        }
        echo "\r" . str_repeat(' ', 20) . "\r";

        // Mensagem principal com efeito de digitação
        echo "\n  ";
        Colors::typeWrite($msg, 18000);
        echo "\n";

        // Valor de dano / cura
        if ($type === 'damage') {
            echo "\n  ";
            Colors::typeWrite(Colors::RED . "  -{$damage} HP!" . Colors::RESET, 30000);
        } else {
            echo "\n  ";
            Colors::typeWrite(Colors::GREEN . "  +{$damage} HP!" . Colors::RESET, 30000);
        }

        echo "\n";
        Colors::pause(800);
    }

    private function animateDefend(Character $c): void
    {
        echo "\n";
        echo "  ";
        Colors::typeWrite(Colors::CYAN . '🛡 ' . Colors::strip($c->getName()) . ' assumiu posição de defesa!' . Colors::RESET, 18000);
        echo "\n";
        Colors::pause(700);
    }

    private function animateVictory(Character $winner): void
    {
        Colors::clear();
        echo "\n\n";
        $stars = Colors::YELLOW . '★ ★ ★ ★ ★' . Colors::RESET;
        echo $this->centerText($stars);
        echo "\n";
        echo $this->centerText(Colors::BOLD . Colors::WHITE . 'FIM DE BATALHA!' . Colors::RESET);
        echo "\n";
        echo $this->divider('═');
        echo "\n";

        $sprite = Sprites::get($winner->getName());
        foreach ($sprite as $line) {
            echo $this->centerText($line);
        }

        echo "\n";
        echo $this->centerText(
            Colors::YELLOW . Colors::BOLD . '🏆  ' . Colors::strip($winner->getName()) . ' venceu!  🏆' . Colors::RESET
        );
        echo "\n";
        echo $this->divider('═');
        echo "\n";
    }

    // ─── Tela título ──────────────────────────────────────────────────────────

    public static function showTitle(): void
    {
        Colors::clear();
        $logo = [
            Colors::YELLOW . ' ____       _                               ' . Colors::RESET,
            Colors::YELLOW . '|  _ \ ___ | | _____ _ __ ___   ___  _ __  ' . Colors::RESET,
            Colors::ORANGE . "| |_) / _ \\| |/ / _ \\ '_ \` _ \\ / _ \\| '_ \\ " . Colors::RESET,
            Colors::RED    . '|  __/ (_) |   <  __/ | | | | | (_) | | | |' . Colors::RESET,
            Colors::RED    . '|_|   \___/|_|\_\___|_| |_| |_|\___/|_| |_|' . Colors::RESET,
        ];

        echo "\n\n";
        foreach ($logo as $line) {
            echo '  ' . $line . "\n";
            usleep(60000);
        }

        echo "\n";
        echo '  ' . Colors::GRAY . str_repeat('─', 46) . Colors::RESET . "\n";
        echo '  ' . Colors::GRAY . '        B A T T L E   A R E N A        ' . Colors::RESET . "\n";
        echo '  ' . Colors::GRAY . str_repeat('─', 46) . Colors::RESET . "\n";
        echo "\n\n";
        Colors::pause(400);
    }

    // ─── Seleção de Pokémon ───────────────────────────────────────────────────

    public static function showPokemonMenu(string $playerLabel): Character
    {
        $options = [
            '1' => ['name' => 'Charizard', 'color' => Colors::ORANGE, 'stats' => 'HP:120 ATK:30 DEF:10'],
            '2' => ['name' => 'Gengar',    'color' => Colors::PURPLE, 'stats' => 'HP:90  ATK:25 DEF:8 '],
            '3' => ['name' => 'Greninja',  'color' => Colors::BLUE,   'stats' => 'HP:100 ATK:22 DEF:12'],
            '4' => ['name' => 'Pikachu',   'color' => Colors::YELLOW, 'stats' => 'HP:85  ATK:28 DEF:8 '],
            '5' => ['name' => 'Venusaur',  'color' => Colors::GREEN,  'stats' => 'HP:130 ATK:20 DEF:15'],
        ];

        while (true) {
            Colors::clear();

            echo "\n";
            echo '  ' . Colors::BOLD . Colors::WHITE . $playerLabel . Colors::RESET . "\n";
            echo '  ' . Colors::GRAY . 'Escolha seu Pokémon:' . Colors::RESET . "\n\n";

            foreach ($options as $key => $opt) {
                $sprite = Sprites::get($opt['name']);
                $preview = isset($sprite[2]) ? $sprite[2] : '';
                echo "  [{$key}] " . $opt['color'] . $opt['name'] . Colors::RESET;
                echo '  ' . Colors::GRAY . $opt['stats'] . Colors::RESET . "\n";
            }

            echo "\n  [0] Sair\n\n";
            $choice = trim(readline('  Escolha: '));

            switch ($choice) {
                case '1': return new Charizard();
                case '2': return new Gengar();
                case '3': return new Greninja();
                case '4': return new Pikachu();
                case '5': return new Venusaur();
                case '0': exit(Colors::GRAY . "\n  Até a próxima!\n" . Colors::RESET);
                default:
                    echo Colors::RED . "\n  Opção inválida!\n" . Colors::RESET;
                    Colors::pause(600);
            }
        }
    }

    // ─── Loop principal ───────────────────────────────────────────────────────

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
        $this->animateVictory($winner);
    }

    private function playTurn(Character $current, Character $enemy, int $turn): void
    {
        $this->printStatusPanel($current, $enemy, $turn);

        // Menu de ações
        $energyNeeded = 20; // mínimo — apenas visual
        $canSpecial   = $current->getEnergy() >= $energyNeeded;
        $specialLabel = Colors::pad(
            $current->getSpecialName() . Colors::GRAY . " ({$current->getEnergy()} EN)" . Colors::RESET,
            30
        );

        echo "\n";
        echo '  ' . Colors::BOLD . Colors::WHITE . '► Ação de ' . Colors::strip($current->getName()) . ':' . Colors::RESET . "\n\n";
        echo '  [' . Colors::CYAN . '1' . Colors::RESET . '] ⚔  Atacar\n';
        echo '  [' . Colors::CYAN . '2' . Colors::RESET . '] 🛡  Defender\n';
        echo '  [' . Colors::CYAN . '3' . Colors::RESET . '] ✦  ' . $specialLabel . "\n";
        echo '  [' . Colors::GRAY  . '0' . Colors::RESET . '] Sair' . "\n\n";

        while (true) {
            $option = trim(readline('  Escolha: '));

            try {
                switch ($option) {

                    case '1':
                        $damage = $current->attack($enemy);
                        $msg    = Colors::strip($current->getName()) . ' atacou '
                                . Colors::strip($enemy->getName()) . '!';
                        $this->addLog($msg);
                        $this->animateAttack(
                            Colors::WHITE . Colors::BOLD . '⚔ ' . $msg . Colors::RESET,
                            $damage
                        );
                        break 2;

                    case '2':
                        $current->defend();
                        $this->addLog(Colors::strip($current->getName()) . ' entrou em posição de defesa.');
                        $this->animateDefend($current);
                        break 2;

                    case '3':
                        $result = $current->specialAbility($enemy);
                        $this->addLog(Colors::strip($result['msg']));
                        $this->animateAttack($result['msg'], $result['value'], $result['type']);
                        break 2;

                    case '0':
                        exit(Colors::GRAY . "\n  Saindo do jogo...\n" . Colors::RESET);

                    default:
                        echo Colors::RED . '  Opção inválida! Tente novamente.' . Colors::RESET . "\n";
                }

            } catch (InsufficientPowerException $e) {
                echo "\n  " . Colors::RED . '⚡ ' . $e->getMessage() . Colors::RESET . "\n\n";
            }
        }
    }
}
