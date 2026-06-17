<?php

require_once 'game/Colors.php';
require_once 'game/Sprites.php';
require_once 'characters/AbilityType.php';
require_once 'characters/AbilityResult.php';
require_once 'characters/Character.php';
require_once 'exceptions/InsufficientPowerException.php';
require_once 'characters/Charizard.php';
require_once 'characters/Gengar.php';
require_once 'characters/Greninja.php';
require_once 'characters/Pikachu.php';
require_once 'characters/Venusaur.php';
require_once 'game/PokemonRoster.php';
require_once 'game/View.php';
require_once 'game/Animation.php';
require_once 'game/Menu.php';
require_once 'game/Game.php';

// Animated title screen
Menu::showTitle();

// Pokémon selection for each player
$player1 = Menu::showPokemonMenu('=== PLAYER 1 ===');
$player2 = Menu::showPokemonMenu('=== PLAYER 2 ===');

// Start the battle
$game = new Game($player1, $player2);
$game->start();
