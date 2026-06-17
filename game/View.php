<?php

/**
 * Everything related to drawing the battle screen to the terminal.
 *
 * View is the only layer allowed to know about colors, layout widths and
 * padding. Game (the controller) only calls these methods and never
 * echoes raw formatted strings itself.
 */
class View
{
    private const BAR_SIZE     = 18;
    private const SPRITE_WIDTH = 20;

    public static function divider(string $char = '─', int $width = 52): string
    {
        return Colors::GRAY . str_repeat($char, $width) . Colors::RESET . "\n";
    }

    public static function centerText(string $text, int $width = 52): string
    {
        $visible = mb_strlen(Colors::strip($text));
        $pad     = max(0, (int) floor(($width - $visible) / 2));
        return str_repeat(' ', $pad) . $text . "\n";
    }

    // str_pad that ignores ANSI codes when counting visible width
    public static function pad(string $str, int $width, string $pad = ' ', int $type = STR_PAD_RIGHT): string
    {
        $visible = mb_strlen(Colors::strip($str));
        $extra   = strlen($str) - $visible;
        return str_pad($str, $width + $extra, $pad, $type);
    }

    public static function statusPanel(Character $active, Character $enemy, int $turn, array $battleLog): void
    {
        Colors::clear();

        echo "\n";
        echo self::centerText(
            Colors::YELLOW . Colors::BOLD . '⚔  POKÉMON BATTLE ARENA  ⚔' . Colors::RESET
        );
        echo self::centerText(Colors::GRAY . "turn {$turn}" . Colors::RESET);
        echo self::divider('═');

        // Sprites side by side
        $sp1  = Sprites::get($active->getName());
        $sp2  = Sprites::get($enemy->getName());
        $rows = max(count($sp1), count($sp2));

        $nameL = '  ' . ' ' . self::pad(self::coloredName($active), 22);
        $nameR = ' ' . self::coloredName($enemy);
        echo $nameL . '    ' . $nameR . "\n";

        for ($i = 0; $i < $rows; $i++) {
            $left  = $sp1[$i] ?? '';
            $right = $sp2[$i] ?? '';
            echo '  ' . self::pad($left, self::SPRITE_WIDTH + 2) . '  ' . $right . "\n";
        }

        echo "\n";

        $hpL = self::pad(self::hpBar($active), 46);
        echo '  ' . $hpL . '  ' . self::hpBar($enemy) . "\n";

        $enL = self::pad(self::enBar($active), 46);
        echo '  ' . $enL . '  ' . self::enBar($enemy) . "\n";

        // Battle log
        if (!empty($battleLog)) {
            echo self::divider('·');
            foreach ($battleLog as $entry) {
                echo '  ' . Colors::GRAY . '▸ ' . Colors::RESET . $entry . "\n";
            }
            echo self::divider('·');
        }
    }

    /**
     * Renders the per-turn action menu (attack / defend / special / quit)
     * and returns the validated choice typed by the player.
     */
    public static function actionMenu(Character $current): string
    {
        $specialLabel = self::pad(
            $current->getSpecialName() . Colors::GRAY . " ({$current->getEnergy()} EN)" . Colors::RESET,
            30
        );

        echo "\n";
        echo '  ' . Colors::BOLD . Colors::WHITE . '► ' . self::coloredName($current) . "'s turn:" . Colors::RESET . "\n\n";
        echo '  [' . Colors::CYAN . '1' . Colors::RESET . '] ⚔  Attack' . "\n";
        echo '  [' . Colors::CYAN . '2' . Colors::RESET . '] 🛡  Defend' . "\n";
        echo '  [' . Colors::CYAN . '3' . Colors::RESET . '] ✦  ' . $specialLabel . "\n";
        echo '  [' . Colors::GRAY . '0' . Colors::RESET . '] Quit' . "\n\n";

        return self::prompt('  Choose: ');
    }

    /**
     * Reads a line from STDIN. Falls back to fgets(STDIN) when the
     * readline() extension is not available (e.g. some PHP CLI builds
     * on Windows), so the game does not crash with an undefined
     * function error.
     */
    public static function prompt(string $label): string
    {
        if (function_exists('readline')) {
            return trim((string) readline($label));
        }

        echo $label;
        return trim((string) fgets(STDIN));
    }

    public static function invalidOption(): void
    {
        echo Colors::RED . '  Invalid option! Try again.' . Colors::RESET . "\n";
    }

    public static function insufficientPower(string $message): void
    {
        echo "\n  " . Colors::RED . '⚡ ' . $message . Colors::RESET . "\n\n";
    }

    public static function quitMessage(): string
    {
        return Colors::GRAY . "\n  Leaving the game...\n" . Colors::RESET;
    }

    /**
     * Looks up the display color for a character by name via the roster,
     * so the domain layer never has to embed ANSI codes itself.
     */
    public static function coloredName(Character $character): string
    {
        foreach (PokemonRoster::all() as $entry) {
            if ($entry['name'] === $character->getName()) {
                return $entry['color'] . Colors::BOLD . $character->getName() . Colors::RESET;
            }
        }

        return $character->getName();
    }

    private static function hpColor(int $current, int $max): string
    {
        $pct = $max > 0 ? $current / $max : 0;
        return match (true) {
            $pct > 0.50 => Colors::HP_HIGH,
            $pct > 0.25 => Colors::HP_MED,
            default     => Colors::HP_LOW,
        };
    }

    private static function makeBar(int $current, int $max, string $fillColor, string $emptyColor = Colors::GRAY): string
    {
        $filled = $max > 0 ? min(self::BAR_SIZE, (int) round(($current / $max) * self::BAR_SIZE)) : 0;
        $empty  = self::BAR_SIZE - $filled;
        return $fillColor . str_repeat('█', $filled) . $emptyColor . str_repeat('░', $empty) . Colors::RESET;
    }

    private static function hpBar(Character $c): string
    {
        $color = self::hpColor($c->getHp(), $c->getMaxHp());
        $pct   = $c->getMaxHp() > 0 ? (int) round($c->getHp() / $c->getMaxHp() * 100) : 0;
        $warn  = $pct < 20 ? Colors::RED . ' ⚠ CRITICAL' . Colors::RESET : '';
        return $color . 'HP' . Colors::RESET
            . '  ' . self::makeBar($c->getHp(), $c->getMaxHp(), $color)
            . ' ' . $color . $c->getHp() . '/' . $c->getMaxHp() . Colors::RESET
            . $warn;
    }

    private static function enBar(Character $c): string
    {
        return Colors::EN_COLOR . 'EN' . Colors::RESET
            . '  ' . self::makeBar($c->getEnergy(), $c->getMaxEnergy(), Colors::EN_COLOR)
            . ' ' . Colors::EN_COLOR . $c->getEnergy() . '/' . $c->getMaxEnergy() . Colors::RESET;
    }
}
