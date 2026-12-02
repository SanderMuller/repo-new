<?php declare(strict_types=1);

namespace SanderMuller\RepoNew\Wizard\Question;

use InvalidArgumentException;
use SanderMuller\RepoNew\RepoInit\PlaceholderSubstituter;
use SanderMuller\RepoNew\Wizard\WizardState;
use Symfony\Component\Console\Style\SymfonyStyle;

/** Lets the user correct the derived root namespace (placeholder-rules.md, "When the agent must ask"). */
final class NamespaceQuestion
{
    public function ask(SymfonyStyle $io, WizardState $state): void
    {
        if (! $state->hasRootNamespace() || $state->namespace !== null || ! $state->interactive) {
            return;
        }

        // ask() returns the validator's result, typed mixed; validate() narrows it.
        $state->namespace = self::validate($io->ask(
            'Root namespace?',
            PlaceholderSubstituter::namespaceFor($state),
            self::validate(...),
        ));
    }

    /** Trims leading and trailing `\`; throws InvalidArgumentException unless the rest is a valid PHP namespace. */
    public static function validate(mixed $answer): string
    {
        $namespace = is_string($answer) ? trim($answer, '\\') : '';

        if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*(\\\\[A-Za-z_][A-Za-z0-9_]*)*\z/', $namespace) !== 1) {
            throw new InvalidArgumentException('Namespace must be PHP namespace segments joined by a single \\, for example SanderMuller\\QueueInsights.');
        }

        $firstSegment = strtolower(explode('\\', $namespace)[0]);
        if (in_array($firstSegment, ['namespace', '__halt_compiler'], true)) {
            throw new InvalidArgumentException("PHP cannot declare a namespace that starts with {$firstSegment}.");
        }

        return $namespace;
    }
}
