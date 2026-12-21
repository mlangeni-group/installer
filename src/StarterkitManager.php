<?php

namespace Machinjiri\Installer;

use Exception;
use InvalidArgumentException;
use Machinjiri\Installer\StarterKits\DefaultKit;
use Machinjiri\Installer\StarterKits\Blog;
use Machinjiri\Installer\StarterKits\Todo;

final class StarterkitManager
{
    public function __construct(private ?string $projectDir = null)
    {
    }

    public function install(string $starterKit, callable $write, array $options = []): void
    {
        if ($this->projectDir === null || trim($this->projectDir) === '') {
            throw new InvalidArgumentException('A project directory is required to install a starter kit.');
        }

        $files = match (strtolower($starterKit)) {
            'default' => $this->defaultFiles($options),
            'blog' => Blog::files(),
            'todo' => Todo::files(),
            'minimal' => [],
            default => throw new InvalidArgumentException('Unknown starter kit: ' . $starterKit),
        };

        foreach ($files as $file) {
            $write($this->projectDir . $file['file'], $file['template']);

            if ($starterKit == 'default') {
                $this->copyIcons($this->projectDir);
            }
        }
    }

    public static function startKits(): array
    {
        return [
            'default' => 'Default Starter kit',
            'blog' => 'Blog Starter kit',
            'todo' => 'Todo Starter kit',
            'minimal' => 'Minimal Starter kit - Just the structure created',
        ];
    }

    private function defaultFiles(array $options): array
    {
        DefaultKit::getOptions($options);

        return DefaultKit::files();
    }

    private function copyIcons(string $projectDir): void 
    {
        $dir = realpath(__DIR__ . '/../res/icons/');
        $icons = ['/icon-192.png', '/icon-512.png'];

        foreach ($icons as $icon) {
            $path = $dir . $icon;
            if (!is_file($path)) throw new Exception('Unable to locate some project files. Kindly re-install the installer.');
            $dest = $projectDir . '/public/icons';
            @mkdir($dest);
            @copy($path,  $dest . $icon);
        }
    }
}