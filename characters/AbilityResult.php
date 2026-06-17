<?php

/**
 * Plain data result of a special ability.
 */
final class AbilityResult
{
    public function __construct(
        public readonly string $abilityName,
        public readonly AbilityType $type,
        public readonly int $value,
    ) {
    }
}
