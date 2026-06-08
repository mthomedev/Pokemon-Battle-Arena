<?php

class Colors
{
    // Reset
    const RESET = "\033[0m";

    // Estilos
    const BOLD      = "\033[1m";
    const DIM       = "\033[2m";
    const BLINK     = "\033[5m";
    const REVERSE   = "\033[7m";

    // Cores básicas (foreground)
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

    // Cores de HP (dinâmicas)
    const HP_HIGH   = "\033[38;5;82m";   // verde
    const HP_MED    = "\033[38;5;220m";  // amarelo
    const HP_LOW    = "\033[38;5;196m";  // vermelho

    // Cores de energia
    const EN_COLOR  = "\033[38;5;39m";   // azul claro

    // Backgrounds para efeitos de flash
    const BG_RED    = "\033[41m";
    const BG_YELLOW = "\033[43m";
    const BG_BLUE   = "\033[44m";

    // RGB true color
    public static function rgb(int $r, int $g, int $b): string
    {
        return "\033[38;2;{$r};{$g};{$b}m";
    }

    // Remove todos os escape codes ANSI de uma string (para str_pad correto)
    public static function strip(string $str): string
    {
        return preg_replace('/\033\[[0-9;]*m/', '', $str);
    }

    // str_pad que ignora os códigos ANSI na contagem de largura
    public static function pad(string $str, int $width, string $pad = ' ', int $type = STR_PAD_RIGHT): string
    {
        $visible = mb_strlen(self::strip($str));
        $extra   = strlen($str) - $visible;
        return str_pad($str, $width + $extra, $pad, $type);
    }

    // Limpa o terminal
    public static function clear(): void
    {
        echo "\033[2J\033[H";
    }

    // Move o cursor para uma posição
    public static function moveTo(int $line, int $col = 1): void
    {
        echo "\033[{$line};{$col}H";
    }

    // Escreve texto letra por letra (efeito de digitação)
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

    // Pausa simples
    public static function pause(int $ms): void
    {
        usleep($ms * 1000);
    }
}
