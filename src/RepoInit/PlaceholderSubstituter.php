<?php declare(strict_types=1);

namespace SanderMuller\RepoNew\RepoInit;

use Carbon\Carbon;
use SanderMuller\RepoNew\Wizard\WizardState;

/**
 * Applies the placeholder transforms documented in repo-init's
 * references/placeholder-rules.md.
 *
 * Same substitution table for file content AND file paths.
 */
final readonly class PlaceholderSubstituter
{
    /** Canonical vendor casing that StudlyCase cannot derive (`sandermuller` → `SanderMuller`, per placeholder-rules.md). */
    private const array VENDOR_NAMESPACES = [
        'sandermuller' => 'SanderMuller',
    ];

    /** @var array<string, string> */
    private array $replacements;

    public function __construct(WizardState $state)
    {
        $vendor = $state->vendor ?? '';
        $package = $state->package ?? '';
        $vendorStudly = self::vendorStudly($vendor);
        $packageStudly = self::studly($package);
        $namespace = self::namespaceFor($state);
        // For JSON sources (composer.json autoload keys).
        $namespaceEscaped = str_replace('\\', '\\\\', $namespace);

        $phpVersion = $state->phpVersion ?? '8.4';
        $testRunner = $state->testFramework ?? 'pest';
        $testCoverageFlag = $testRunner === 'phpunit' ? '--coverage-html=coverage' : '--coverage';

        // .config/boost.php `->withTags(['voice'__SKILL_TAGS__])`: each picked tag
        // rendered as `, '<tag>'` (leading comma-space), or empty when nothing is picked.
        $skillTags = implode('', array_map(
            static fn (string $tag): string => ", '{$tag}'",
            $state->skillTags ?? [],
        ));

        $this->replacements = [
            '__VENDOR__' => $vendor,
            '__PACKAGE__' => $package,
            '__VENDOR_STUDLY__' => $vendorStudly,
            '__PACKAGE_STUDLY__' => $packageStudly,
            '__NAMESPACE_ESCAPED__' => $namespaceEscaped,
            '__NAMESPACE__' => $namespace,
            '__DESCRIPTION__' => $state->description ?? '',
            '__AUTHOR_NAME__' => $state->authorName ?? '',
            '__AUTHOR_EMAIL__' => $state->authorEmail ?? '',
            '__PHP_VERSION__' => "^{$phpVersion}",
            '__LARAVEL_VERSIONS__' => $state->laravelVersions ?? '',
            '__PHP_VERSION_NEON__' => str_replace('.', '', $phpVersion),
            '__YEAR__' => (string) (int) Carbon::now()
                ->format('Y'),
            '__TEST_RUNNER__' => $testRunner,
            '__TEST_COVERAGE_FLAG__' => $testCoverageFlag,
            '__SKILL_TAGS__' => $skillTags,
        ];
    }

    public function substitute(string $input): string
    {
        // Order matters: __NAMESPACE_ESCAPED__ must replace before
        // __NAMESPACE__ (longer first). The replacements array is built
        // in long-first order; reinforce via strtr which does single-pass
        // multi-pattern replacement.
        return strtr($input, $this->replacements);
    }

    public static function namespaceFor(WizardState $state): string
    {
        return $state->namespace
            ?? self::vendorStudly($state->vendor ?? '') . '\\' . self::studly($state->package ?? '');
    }

    /** StudlyCase, except for a vendor in VENDOR_NAMESPACES. */
    public static function vendorStudly(string $vendor): string
    {
        return self::VENDOR_NAMESPACES[strtolower($vendor)] ?? self::studly($vendor);
    }

    /**
     * StudlyCase per placeholder-rules.md:
     *  1. Split on `-` and `_`.
     *  2. Lowercase each part.
     *  3. Uppercase first letter of each part.
     *  4. Concatenate.
     */
    public static function studly(string $input): string
    {
        $parts = preg_split('/[-_]+/', $input);
        if ($parts === false) {
            $parts = [];
        }

        $out = '';
        foreach ($parts as $part) {
            $part = strtolower($part);
            if ($part === '') {
                continue;
            }

            $out .= ucfirst($part);
        }

        return $out;
    }

    /** @return array<string, string> */
    public function replacements(): array
    {
        return $this->replacements;
    }
}
