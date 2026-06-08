<?php

require_once 'characters/colors.php';
require_once 'characters/sprites.php';
require_once 'characters/character.php';
require_once 'exceptions/insufficientPower.php';
require_once 'characters/Charizard.php';
require_once 'characters/Gengar.php';
require_once 'characters/Greninja.php';
require_once 'characters/Pikachu.php';
require_once 'characters/Venusaur.php';
require_once 'characters/game.php';

// Tela título animada
Game::showTitle();

// Seleção de Pokémon para cada jogador
$player1 = Game::showPokemonMenu('=== JOGADOR 1 ===');
$player2 = Game::showPokemonMenu('=== JOGADOR 2 ===');

// Início da batalha
$game = new Game($player1, $player2);
$game->start();
