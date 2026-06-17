# Pokémon Battle - PHP OOP

A small terminal battle game built to practice Object-Oriented Programming in PHP.

## Characters

- Charizard
- Gengar
- Greninja
- Pikachu
- Venusaur

## Concepts Used

- Abstract classes
- Inheritance
- Encapsulation
- Polymorphism
- Exception handling
- Enums and readonly value objects
- Constants
- Separation of concerns (domain / controller / view)
- Organization across multiple files

## Project Structure

```
PokePHP/
├── index.php                 Entry point: wires everything together
├── characters/                Domain layer (no presentation logic)
│   ├── Character.php          Abstract base class
│   ├── AbilityResult.php      Value object returned by specialAbility()
│   ├── AbilityType.php        Enum: Damage | Heal
│   ├── Charizard.php
│   ├── Gengar.php
│   ├── Greninja.php
│   ├── Pikachu.php
│   └── Venusaur.php
├── game/                      Controller + view layer
│   ├── Game.php                Battle controller/orchestrator
│   ├── View.php                All screen rendering and input prompts
│   ├── Animation.php           Terminal animations
│   ├── Menu.php                Title screen and Pokémon selection
│   ├── PokemonRoster.php       Single source of truth for playable Pokémon
│   ├── Sprites.php             ASCII art sprites
│   └── Colors.php              ANSI color codes and terminal helpers
└── exceptions/
    └── InsufficientPowerException.php
```

The `characters/` classes only hold battle stats and rules; they never
contain colors or formatted strings. All presentation (colors, layout,
prompts, menus) lives in `game/`, and `Game` only orchestrates turns,
delegating every echo/read to `View`.

## How to Run

```bash
php index.php
```
