<?php

/**
 * ASCII sprites for each Pokémon, purely a view-layer concern.
 */
class Sprites
{
    // 7-line ASCII sprites per Pokémon
    // Each line should be exactly 18 visible chars for the layout to work

    public static function get(string $pokemonName): array
    {
        $name = strtolower($pokemonName);

        return match (true) {
            str_contains($name, 'charizard') => self::charizard(),
            str_contains($name, 'pikachu')   => self::pikachu(),
            str_contains($name, 'gengar')    => self::gengar(),
            str_contains($name, 'greninja')  => self::greninja(),
            str_contains($name, 'venusaur')  => self::venusaur(),
            default                          => self::unknown(),
        };
    }

    private static function charizard(): array
    {
        $r = Colors::ORANGE;
        $y = Colors::YELLOW;
        $R = Colors::RESET;
        return [
            "{$r}    /\\_____/\\    {$R}",
            "{$r}   / o     o \\   {$R}",
            "{$y}  ( ==  ^  == )  {$R}",
            "{$r}   \\   ~~~   /   {$R}",
            "{$r}   /|  |||  |\\   {$R}",
            "{$y}  (_|  |||  |_)  {$R}",
            "{$r}     ~~   ~~     {$R}",
        ];
    }

    private static function pikachu(): array
    {
        $y = Colors::YELLOW;
        $r = Colors::RED;
        $R = Colors::RESET;
        return [
            "{$y}  /\\_____  __/\\  {$R}",
            "{$y} | o   o ||  |  {$R}",
            "{$y} |   w   ||  |  {$R}",
            "{$r} | ^^  ^^ \\__/  {$R}",
            "{$y}  \\___________/  {$R}",
            "{$y}      |   |      {$R}",
            "{$y}   ~~~     ~~~   {$R}",
        ];
    }

    private static function gengar(): array
    {
        $p = Colors::PURPLE;
        $w = Colors::WHITE;
        $R = Colors::RESET;
        return [
            "{$p}   /\\_______/\\   {$R}",
            "{$p}  / {$w}*{$p}     {$w}*{$p} \\  {$R}",
            "{$p} |    ___    |  {$R}",
            "{$p} |   /   \\   |  {$R}",
            "{$p}  \\ |_____| /   {$R}",
            "{$p}  /|_|_|_|_|\\  {$R}",
            "{$p} /  \\_____/  \\  {$R}",
        ];
    }

    private static function greninja(): array
    {
        $b = Colors::BLUE;
        $c = Colors::CYAN;
        $R = Colors::RESET;
        return [
            "{$b}    /~~~~~\\     {$R}",
            "{$b}   | o   o |    {$R}",
            "{$c}   |  ===  |    {$R}",
            "{$b}    \\_____/     {$R}",
            "{$b}   /|     |\\    {$R}",
            "{$c}  / |     | \\   {$R}",
            "{$b}    |_____|     {$R}",
        ];
    }

    private static function venusaur(): array
    {
        $g = Colors::GREEN;
        $G = "\033[38;5;22m";
        $R = Colors::RESET;
        return [
            "{$g}  {$G}^{$g} /~~~~~\\ {$G}^{$g}  {$R}",
            "{$g} {$G}(+){$g}|     |{$G}(+){$g} {$R}",
            "{$g}    | o   o |    {$R}",
            "{$g}    |  ___  |    {$R}",
            "{$g}     \\_____/     {$R}",
            "{$g}    /|     |\\    {$R}",
            "{$g}   /_|_____|_\\   {$R}",
        ];
    }

    private static function unknown(): array
    {
        $g = Colors::GRAY;
        $R = Colors::RESET;
        return [
            "{$g}    _______      {$R}",
            "{$g}   /       \\     {$R}",
            "{$g}  | ?     ? |    {$R}",
            "{$g}  |    _    |    {$R}",
            "{$g}   \\_______/     {$R}",
            "{$g}    |     |      {$R}",
            "{$g}    |_____|      {$R}",
        ];
    }
}
