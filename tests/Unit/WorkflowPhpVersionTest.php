<?php declare(strict_types=1);

use SanderMuller\RepoNew\Scaffolder\WorkflowPhpVersion;

function workflowMatrixStub(): string
{
    return <<<'YAML'
            include:
              # Floor
              - { php: '8.5', stability: prefer-lowest }
              # Ceiling
              - { php: '8.5', stability: prefer-stable }
              # Newest PHP
              - { php: '8.6', stability: prefer-stable }

              php-version: '8.5'

        YAML;
}

beforeEach(function (): void {
    $this->tmp = sys_get_temp_dir() . '/workflow-php-' . bin2hex(random_bytes(4));
    mkdir($this->tmp . '/.github/workflows', 0o755, true);
    $this->workflow = $this->tmp . '/.github/workflows/run-tests.yml';
    file_put_contents($this->workflow, workflowMatrixStub());
});

afterEach(function (): void {
    unlink($this->workflow);
    rmdir($this->tmp . '/.github/workflows');
    rmdir($this->tmp . '/.github');
    rmdir($this->tmp);
});

it('keeps the newer cell when the floor is the version the stubs pin', function (): void {
    new WorkflowPhpVersion()->apply($this->tmp, '8.5');

    expect(file_get_contents($this->workflow))->toBe(workflowMatrixStub());
});

it('raises the lower cells and removes the one that repeats', function (): void {
    new WorkflowPhpVersion()->apply($this->tmp, '8.6');

    expect(file_get_contents($this->workflow))->toBe(<<<'YAML'
        include:
          # Floor
          - { php: '8.6', stability: prefer-lowest }
          # Ceiling
          - { php: '8.6', stability: prefer-stable }

          php-version: '8.6'

    YAML);
});
