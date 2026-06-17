<?php

/**
 * Title screen and Pokémon selection screen.
 */
class Menu
{
    public static function showTitle(): void
    {
        Colors::clear();
        $logo = [
            Colors::YELLOW . ' ____       _                               ' . Colors::RESET,
            Colors::YELLOW . '|  _ \\ ___ | | _____ _ __ ___   ___  _ __  ' . Colors::RESET,
            Colors::ORANGE . "| |_) / _ \\| |/ / _ \\' _ \\` _ \\ / _ \\| '_ \\ " . Colors::RESET,
            Colors::RED    . '|  __/ (_) |   <  __/ | | | | | (_) | | | |' . Colors::RESET,
            Colors::RED    . '|_|   \\___/|_|\\_\\___|_| |_| |_|\\___/|_| |_|' . Colors::RESET,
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

    public static function showPokemonMenu(string $playerLabel): Character
    {
        $roster = PokemonRoster::all();

        while (true) {
            Colors::clear();

            echo "\n";
            echo '  ' . Colors::BOLD . Colors::WHITE . $playerLabel . Colors::RESET . "\n";
            echo '  ' . Colors::GRAY . 'Choose your Pokémon:' . Colors::RESET . "\n\n";

            foreach ($roster as $key => $entry) {
                $stats = self::formatStats($entry['factory']());
                echo "  [{$key}] " . $entry['color'] . $entry['name'] . Colors::RESET;
                echo '  ' . Colors::GRAY . $stats . Colors::RESET . "\n";
            }

            echo "\n  [0] Quit\n\n";
            $choice = View::prompt('  Choose: ');

            if ($choice === '0') {
                exit(Colors::GRAY . "\n  See you next time!\n" . Colors::RESET);
            }

            $character = PokemonRoster::create($choice);
            if ($character !== null) {
                return $character;
            }

            echo Colors::RED . "\n  Invalid option!\n" . Colors::RESET;
            Colors::pause(600);
        }
    }
    private static function formatStats(Character $character): string
    {
        return sprintf(
            'HP:%-4d ATK:%-3d DEF:%-3d',
            $character->getMaxHp(),
            $character->getAttack(),
            $character->getDefense()
        );
    }
}
