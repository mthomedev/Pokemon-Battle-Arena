<?php

/**
 * Single source of truth for which playable Pokémon exist.
*/
final class PokemonRoster
{
    /**
     * @return array<string, array{name: string, color: string, factory: callable(): Character}>
     */
    public static function all(): array
    {
        return [
            '1' => [
                'name'    => 'Charizard',
                'color'   => Colors::ORANGE,
                'factory' => static fn (): Character => new Charizard(),
            ],
            '2' => [
                'name'    => 'Gengar',
                'color'   => Colors::PURPLE,
                'factory' => static fn (): Character => new Gengar(),
            ],
            '3' => [
                'name'    => 'Greninja',
                'color'   => Colors::BLUE,
                'factory' => static fn (): Character => new Greninja(),
            ],
            '4' => [
                'name'    => 'Pikachu',
                'color'   => Colors::YELLOW,
                'factory' => static fn (): Character => new Pikachu(),
            ],
            '5' => [
                'name'    => 'Venusaur',
                'color'   => Colors::GREEN,
                'factory' => static fn (): Character => new Venusaur(),
            ],
        ];
    }

    public static function create(string $key): ?Character
    {
        $entry = self::all()[$key] ?? null;
        return $entry ? ($entry['factory'])() : null;
    }
}
