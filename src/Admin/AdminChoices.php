<?php

declare(strict_types=1);

namespace App\Admin;

final class AdminChoices
{
    /**
     * @param class-string<\BackedEnum> $enumClass
     *
     * @return array<string, \BackedEnum>
     */
    public static function fromEnum(string $enumClass): array
    {
        $choices = [];
        foreach ($enumClass::cases() as $case) {
            $label = method_exists($case, 'label') ? $case->label() : $case->name;
            $choices[$label] = $case;
        }

        return $choices;
    }
}
