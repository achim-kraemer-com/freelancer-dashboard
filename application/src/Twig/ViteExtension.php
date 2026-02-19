<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class ViteExtension extends AbstractExtension
{
    private bool $dev;

    public function __construct(string $appEnv)
    {
        // DEV Mode, wenn APP_ENV=dev
        $this->dev = $appEnv === 'dev';
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('vite_asset', [$this, 'viteAsset'], ['is_safe' => ['html']])
        ];
    }

    public function viteAsset(string $entry): string
    {
        if ($this->dev) {
            return sprintf(
                '<script type="module" src="http://localhost:5173/build/%s"></script>',
                $entry
            );
        }

        $manifestPath = __DIR__ . '/../../public/build/manifest.json';
        $manifest = json_decode(file_get_contents($manifestPath), true);
        $entryData = $manifest[$entry] ?? null;

        if (!$entryData) {
            throw new \RuntimeException("Entry $entry not found in manifest.json");
        }

        $tags = [];
        if (!empty($entryData['css'])) {
            foreach ($entryData['css'] as $cssFile) {
                $tags[] = sprintf('<link rel="stylesheet" href="/build/%s">', $cssFile);
            }
        }
        $tags[] = sprintf('<script type="module" src="/build/%s"></script>', $entryData['file']);

        return implode("\n", $tags);
    }
}
