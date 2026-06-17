<?php

class Animation
{
    public static function attack(string $coloredMessage, int $value, AbilityType $type = AbilityType::Damage): void
    {
        $frames = ['·', '··', '···', '····', '·····'];

        echo "\n";
        foreach ($frames as $frame) {
            echo "\r  " . Colors::GRAY . $frame . Colors::RESET;
            Colors::pause(80);
        }
        echo "\r" . str_repeat(' ', 20) . "\r";

        echo "\n  ";
        Colors::typeWrite($coloredMessage, 18000);
        echo "\n";

        echo "\n  ";
        if ($type === AbilityType::Damage) {
            Colors::typeWrite(Colors::RED . "  -{$value} HP!" . Colors::RESET, 30000);
        } else {
            Colors::typeWrite(Colors::GREEN . "  +{$value} HP!" . Colors::RESET, 30000);
        }

        echo "\n";
        Colors::pause(800);
    }

    public static function defend(Character $c): void
    {
        echo "\n";
        echo "  ";
        Colors::typeWrite(Colors::CYAN . '🛡 ' . View::coloredName($c) . ' is now defending!' . Colors::RESET, 18000);
        echo "\n";
        Colors::pause(700);
    }

    public static function victory(Character $winner): void
    {
        Colors::clear();
        echo "\n\n";
        $stars = Colors::YELLOW . '★ ★ ★ ★ ★' . Colors::RESET;
        echo View::centerText($stars);
        echo "\n";
        echo View::centerText(Colors::BOLD . Colors::WHITE . 'BATTLE OVER!' . Colors::RESET);
        echo "\n";
        echo View::divider('═');
        echo "\n";

        $sprite = Sprites::get($winner->getName());
        foreach ($sprite as $line) {
            echo View::centerText($line);
        }

        echo "\n";
        echo View::centerText(
            Colors::YELLOW . Colors::BOLD . '🏆  ' . View::coloredName($winner) . ' wins!  🏆' . Colors::RESET
        );
        echo "\n";
        echo View::divider('═');
        echo "\n";
    }
}
