<?php declare(strict_types=1);

namespace SanderMuller\RepoNew\Scaffolder;

use RuntimeException;

/**
 * The repo-init workflow stubs pin the package floor, and a newer PHP next to
 * it. A cell below the scaffold's own floor cannot install against its
 * `require.php`, so every lower pin in .github/workflows/*.yml moves up to the
 * chosen version. A matrix cell that then repeats an earlier one is removed.
 */
final class WorkflowPhpVersion
{
    public function apply(string $targetDir, string $phpVersion): void
    {
        $workflows = glob($targetDir . '/.github/workflows/*.yml');

        foreach ($workflows === false ? [] : $workflows as $path) {
            $contents = file_get_contents($path);
            if ($contents === false) {
                throw new RuntimeException("Failed to read {$path}");
            }

            $updated = $this->raise($contents, $phpVersion);

            if ($updated !== $contents && file_put_contents($path, $updated) === false) {
                throw new RuntimeException("Failed to write {$path}");
            }
        }
    }

    private function raise(string $yaml, string $phpVersion): string
    {
        $raised = (string) preg_replace_callback(
            "#\\b(php(?:-version)?:\\s*\\[?)'(\\d+\\.\\d+)'#",
            static fn (array $match): string => version_compare($match[2], $phpVersion, '<')
                ? "{$match[1]}'{$phpVersion}'"
                : $match[0],
            $yaml,
        );

        return $raised === $yaml ? $yaml : $this->withoutRepeatedCells($raised);
    }

    private function withoutRepeatedCells(string $yaml): string
    {
        $seen = [];

        // Each cell goes together with the comment line that labels it.
        return (string) preg_replace_callback(
            "#^(?:[ \t]*\\#[^\n]*\n)?[ \t]*- (\\{ php:[^}\n]*\\})\n#m",
            static function (array $match) use (&$seen): string {
                if (isset($seen[$match[1]])) {
                    return '';
                }

                $seen[$match[1]] = true;

                return $match[0];
            },
            $yaml,
        );
    }
}
