<?php

namespace Machinjiri\Installer\Console;

use RuntimeException;
use Symfony\Component\Console\Style\SymfonyStyle;

final class Select
{
    public static function ask(SymfonyStyle $io, string $question, array $choices, mixed $default = null): mixed
    {
        if (! static::isInteractive()) {
            return static::resolveDefault($choices, $default);
        }

        $options = [];
        foreach ($choices as $key => $label) {
            $options[is_int($key) ? $label : (string) $key] = (string) $label;
        }

        $keys = array_keys($options);
        $count = count($keys);
        if ($count === 0) {
            return $default;
        }

        $index = $default === null ? 0 : array_search($default, $keys, true);
        if ($index === false || $index < 0) {
            $index = 0;
        }

        $saved = static::stty('-g');
        $restored = false;
        $restore = static function () use (&$restored, $saved): void {
            if ($restored) {
                return;
            }
            $restored = true;
            fwrite(\STDOUT, "\033[?25h");
            if ($saved !== null && $saved !== '') {
                static::stty($saved);
            }
        };
        register_shutdown_function($restore);

        if (function_exists('pcntl_signal')) {
            pcntl_signal(SIGINT, static function () use ($restore): void {
                $restore();
                exit(130);
            });
            pcntl_signal(SIGTERM, static function () use ($restore): void {
                $restore();
                exit(143);
            });
        }

        stream_set_timeout(\STDIN, 0, 150000);
        static::stty('-icanon -echo');
        fwrite(\STDOUT, "\033[?25l");

        try {
            static::render($io, $question, $options, $keys, $index, true);
            while (true) {
                $key = static::readKey();
                if ($key === 'enter') {
                    return $keys[$index];
                }
                if ($key === 'ctrl_c' || $key === 'quit') {
                    $restore();
                    exit(130);
                }
                if ($key === 'up') {
                    $index = max(0, $index - 1);
                } elseif ($key === 'down') {
                    $index = min($count - 1, $index + 1);
                }
                static::render($io, $question, $options, $keys, $index, false);
            }
        } finally {
            $restore();
        }
    }

    private static function isInteractive(): bool
    {
        return posix_isatty(\STDIN) && posix_isatty(\STDOUT);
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

    private static function render(
        SymfonyStyle $io,
        string $question,
        array $options,
        array $keys,
        int $index,
        bool $first
    ): void {
        $out = \STDOUT;
        if ($first) {
            fwrite($out, "\n{$question}\n");
        } else {
            fwrite($out, "\033[" . count($keys) . "A");
        }

        foreach ($keys as $i => $key) {
            $label = $options[$key];
            $selected = $i === $index;
            $line = $selected
                ? "\033[44m\033[37m \033[1m➤\033[22m {$label} \033[0m"
                : "   {$label}";
            fwrite($out, "\033[2K\r{$line}\n");
        }
    }

    private static function readKey(): string
    {
        $first = fread(\STDIN, 1);
        if ($first === '' || $first === false) {
            return 'ignore';
        }

        if ($first === "\x1b") {
            $second = fread(\STDIN, 1);
            if ($second === '' || $second === false || $second !== '[') {
                return 'ignore';
            }
            $third = fread(\STDIN, 1);
            if ($third === '' || $third === false) {
                return 'ignore';
            }

            return match ($third) {
                'A' => 'up',
                'B' => 'down',
                'C' => 'right',
                'D' => 'left',
                default => 'ignore',
            };
        }

        if ($first === "\r" || $first === "\n") {
            return 'enter';
        }
        if ($first === "\x03") {
            return 'ctrl_c';
        }
        if ($first === 'q' || $first === 'Q') {
            return 'quit';
        }

        return 'ignore';
    }

    private static function stty(string $args): void
    {
        $device = static::ttyDevice();
        if ($device === null) {
            return;
        }
        shell_exec('stty -f ' . escapeshellarg($device) . ' ' . escapeshellarg($args) . ' 2>/dev/null');
    }

    private static function ttyDevice(): ?string
    {
        foreach ([\STDIN, \STDOUT] as $stream) {
            $device = @posix_ttyname($stream);
            if ($device !== false) {
                return $device;
            }
        }
        return null;
    }
}
