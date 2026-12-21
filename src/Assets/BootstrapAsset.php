<?php

declare(strict_types=1);

namespace Yiisoft\Bootstrap5\Assets;

use Yiisoft\Assets\AssetManager;
use Yiisoft\Assets\AssetBundle;
use Yiisoft\Files\PathMatcher\PathMatcher;

/**
 * Asset bundle for the Bootstrap files.
 *
 * @phpstan-import-type CssFile from AssetManager
 * @phpstan-import-type JsFile from AssetManager
 */
final class BootstrapAsset extends AssetBundle
{
    public ?string $basePath = '@assets';

    public ?string $baseUrl = '@assetsUrl';

    public ?string $sourcePath = '@npm/bootstrap/dist';

    /**
     * @var (string|CssFile)[]
     */
    public array $css = [
        'css/bootstrap.css',
    ];

    /**
     * @var (string|JsFile)[]
     */
    public array $js = [
        'js/bootstrap.bundle.js',
    ];

    public function __construct()
    {
        $pathMatcher = new PathMatcher();

        $this->publishOptions = [
            'filter' => $pathMatcher->only(
                '**css/bootstrap.css',
                '**css/bootstrap.css.map',
                '**js/bootstrap.bundle.js',
                '**js/bootstrap.bundle.js.map',
            ),
        ];
    }
}
