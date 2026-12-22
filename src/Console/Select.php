<?php

namespace Machinjiri\Installer\Console;

use PhpSchool\CliMenu\Builder\CliMenuBuilder;
use PhpSchool\CliMenu\CliMenu;
use Symfony\Component\Console\Input\InputInterface;

final class Select
{
    public static function ask(InputInterface $input, string $question, array $choices, mixed $default = null): mixed
    {
        if (! static::isInteractive()) {
            return static::resolveDefault($choices, $default);
        }

        $builder = new CliMenuBuilder();
        $selected = null;

        foreach ($choices as $key => $label) {
            $builder->addItem(
                strval($label),
                function (CliMenu $menu) use ($key, &$selected): void {
                    $selected = $key;
                    $menu->close();
                }
            );
        }

        $menu = $builder
            ->setTitle(strval($question))
            ->build();

        $menu->open();

        return $selected ?? $default;
    }

    private static function isInteractive(): bool
    {
        return function_exists('posix_isatty')
            && posix_isatty(\STDIN)
            && posix_isatty(\STDOUT);
    }

    /**
     * @param list<string>|array<string, string> $choices
     */
    private static function resolveDefault(array $choices, mixed $default): mixed
    {
        $keys = [];
        foreach ($choices as $key => $label) {
            $keys[] = is_int($key) ? $label : $key;
        }
        if ($default !== null && in_array($default, $keys, true)) {
            return $default;
        }
        return $keys[0] ?? null;
    }
}
