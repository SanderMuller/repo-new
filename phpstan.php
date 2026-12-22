<?php declare(strict_types=1);

use SanderMuller\PhpstanPreset\Preset;

return Preset::package()
    ->withParameters([
        'symplify' => [
            'modern' => true,
            'collections' => true,
        ],
    ])
    ->build();
