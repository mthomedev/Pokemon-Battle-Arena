<?php

/**
 * ANSI terminal color codes and small string helpers for the view layer.
 *
 * Nothing outside the view (View, Animation, Menu) should depend on this
 * class directly; the domain (Character and subclasses) must stay free of
 * any presentation detail.
 */
class Colors
{
    // Reset
    const RESET = "\033[0m";

    // Styles
    const BOLD    = "\033[1m";
    const DIM     = "\033[2m";
    const BLINK   = "\033[5m";
    const REVERSE = "\033[7m";

    // Basic foreground colors
    const RED    = "\033[38;5;196m";
    const ORANGE = "\033[38;5;208m";
    const YELLOW = "\033[38;5;220m";
    const GREEN  = "\033[38;5;82m";
    const BLUE   = "\033[38;5;39m";
    const PURPLE = "\033[38;5;141m";
    const CYAN   = "\033[38;5;51m";
    const WHITE  = "\033[38;5;255m";
    const GRAY   = "\033[38;5;240m";
    const PINK   = "\033[38;5;213m";

    // HP colors (dynamic)
    const HP_HIGH = "\033[38;5;82m";  // green
    const HP_MED  = "\033[38;5;220m"; // yellow
    const HP_LOW  = "\033[38;5;196m"; // red

    // Energy color
    const EN_COLOR = "\033[38;5;39m"; // light blue

    // Backgrounds for flash effects
    const BG_RED    = "\033[41m";
    const BG_YELLOW = "\033[43m";
    const BG_BLUE   = "\033[44m";

    // True color RGB
    public static function rgb(int $r, int $g, int $b): string
    {
        return "\033[38;2;{$r};{$g};{$b}m";
    }

    // Strips all ANSI escape codes from a string (so str_pad works correctly)
    public static function strip(string $str): string
    {
        return preg_replace('/\033\[[0-9;]*m/', '', $str);
    }

    // Clears the terminal
    public static function clear(): void
    {
        echo "\033[2J\033[H";
    }

    // Moves the cursor to a given position
    public static function moveTo(int $line, int $col = 1): void
    {
        echo "\033[{$line};{$col}H";
    }

    // Writes text one character at a time (typewriter effect)
    public static function typeWrite(string $text, int $delayUs = 25000): void
    {
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($chars as $char) {
            echo $char;
            if ($char !== ' ' && $char !== "\n") {
                usleep($delayUs);
            }
        }
    }

    // Simple pause
    public static function pause(int $ms): void
    {
        usleep($ms * 1000);
    }
}
