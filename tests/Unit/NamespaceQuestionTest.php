<?php declare(strict_types=1);

use SanderMuller\RepoNew\Wizard\Question\NamespaceQuestion;
use SanderMuller\RepoNew\Wizard\Wizard;
use SanderMuller\RepoNew\Wizard\WizardState;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Console\Style\SymfonyStyle;

function namespaceQuestionState(): WizardState
{
    $state = new WizardState();
    $state->category = 'php-package';
    $state->vendor = 'acme';
    $state->package = 'queue-insights';

    return $state;
}

function namespaceQuestionIo(string ...$answers): SymfonyStyle
{
    $input = new ArrayInput([]);
    $stream = fopen('php://memory', 'r+');
    assert($stream !== false);
    fwrite($stream, implode("\n", $answers) . "\n");
    rewind($stream);
    $input->setStream($stream);

    return new SymfonyStyle($input, new BufferedOutput());
}

it('keeps the derived namespace when the user accepts the default', function (): void {
    $state = namespaceQuestionState();

    new NamespaceQuestion()->ask(namespaceQuestionIo(''), $state);

    expect($state->namespace)->toBe('Acme\\QueueInsights');
});

it('stores the namespace the user types instead of the default', function (): void {
    $state = namespaceQuestionState();

    new NamespaceQuestion()->ask(namespaceQuestionIo('AcMe\\Queue'), $state);

    expect($state->namespace)->toBe('AcMe\\Queue');
});

it('asks again after an invalid namespace', function (): void {
    $state = namespaceQuestionState();

    new NamespaceQuestion()->ask(namespaceQuestionIo('acme/queue', 'Acme\\Queue'), $state);

    expect($state->namespace)->toBe('Acme\\Queue');
});

it('skips when the namespace is already set, the run is non-interactive, or the category has no PHP namespace', function (WizardState $state, ?string $expected): void {
    new NamespaceQuestion()->ask(namespaceQuestionIo('Other\\Name'), $state);

    expect($state->namespace)->toBe($expected);
})->with([
    'set via --namespace' => function (): array {
        $state = namespaceQuestionState();
        $state->namespace = 'Acme\\Fixed';

        return [$state, 'Acme\\Fixed'];
    },
    'non-interactive' => function (): array {
        $state = namespaceQuestionState();
        $state->interactive = false;

        return [$state, null];
    },
    'skill-bundle' => function (): array {
        $state = namespaceQuestionState();
        $state->category = 'skill-bundle';

        return [$state, null];
    },
    'laravel-project' => function (): array {
        $state = namespaceQuestionState();
        $state->category = 'laravel-project';

        return [$state, null];
    },
]);

it('normalises and validates a namespace', function (): void {
    expect(NamespaceQuestion::validate('\\Acme\\Queue\\'))->toBe('Acme\\Queue')
        ->and(fn () => NamespaceQuestion::validate('Acme\\9Queue'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => NamespaceQuestion::validate('Acme\\\\Queue'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => NamespaceQuestion::validate(''))->toThrow(InvalidArgumentException::class)
        ->and(fn () => NamespaceQuestion::validate("Acme\\Queue\n"))->toThrow(InvalidArgumentException::class);
});

it('rejects a first segment PHP cannot declare', function (string $namespace): void {
    expect(fn () => NamespaceQuestion::validate($namespace))->toThrow(InvalidArgumentException::class);
})->with(['namespace', 'Namespace\\Acme', '__halt_compiler', '__HALT_COMPILER\\Acme']);

it('accepts a reserved word after the first segment', function (): void {
    expect(NamespaceQuestion::validate('Acme\\Namespace'))->toBe('Acme\\Namespace');
});

it('asks for the namespace during a wizard run', function (): void {
    $state = namespaceQuestionState();
    $state->description = 'Demo.';
    $state->phpVersion = '8.4';
    $state->skillTags = [];

    new Wizard()->run(namespaceQuestionIo('Acme\\Queue'), $state);

    expect($state->namespace)->toBe('Acme\\Queue');
});
