<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use Symfony\Component\Yaml\Yaml;

$rootDir = dirname(__DIR__);
$docsDir = $rootDir . '/docs';
$metaDir = $docsDir . '/meta';
$validateScript = __DIR__ . '/validate.php';

$schemaToMetaFile = [
    'entity' => 'entity.yaml',
    'endpoint' => 'endpoint.yaml',
    'event-listener' => 'event-listener.yaml',
    'job' => 'job.yaml',
    'operation' => 'operation.yaml',
];

if (!is_file($validateScript)) {
    fwrite(STDERR, "validate.php not found at {$validateScript}\n");
    exit(2);
}

if (!is_dir($docsDir)) {
    fwrite(STDERR, "Docs directory not found at {$docsDir}\n");
    exit(2);
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($docsDir, FilesystemIterator::SKIP_DOTS)
);

$files = [];
foreach ($iterator as $fileInfo) {
    if (!$fileInfo->isFile()) {
        continue;
    }

    $path = $fileInfo->getPathname();
    if (!str_ends_with($path, '.yaml')) {
        continue;
    }

    if (str_starts_with($path, $metaDir . DIRECTORY_SEPARATOR)) {
        continue;
    }

    $files[] = $path;
}

sort($files);

if (count($files) === 0) {
    echo "No YAML docs files found outside docs/meta.\n";
    exit(0);
}

$failures = 0;
$passed = 0;
$total = count($files);

foreach ($files as $filePath) {
    $relativePath = str_replace($rootDir . DIRECTORY_SEPARATOR, '', $filePath);

    try {
        $data = Yaml::parseFile($filePath);
    } catch (Throwable $exception) {
        fwrite(STDERR, "[ERROR] {$relativePath}\n");
        fwrite(STDERR, "  Failed to parse YAML: {$exception->getMessage()}\n");
        $failures++;
        continue;
    }

    if (!is_array($data)) {
        fwrite(STDERR, "[ERROR] {$relativePath}\n");
        fwrite(STDERR, "  Expected YAML object at top level.\n");
        $failures++;
        continue;
    }

    $schemaName = is_string($data['schema'] ?? null) ? $data['schema'] : null;

    // Backward-compatible fallback for older docs that do not yet declare schema.
    if ($schemaName === null) {
        if (isset($data['entity'])) {
            $schemaName = 'entity';
        } elseif (is_string($data['kind'] ?? null)) {
            $kind = $data['kind'];
            if ($kind === 'eventListener') {
                $schemaName = 'event-listener';
            } else {
                $schemaName = $kind;
            }
        }
    }

    if ($schemaName === null || !isset($schemaToMetaFile[$schemaName])) {
        $supported = implode(', ', array_keys($schemaToMetaFile));
        fwrite(STDERR, "[ERROR] {$relativePath}\n");
        fwrite(STDERR, "  Missing or unsupported schema. Supported values: {$supported}\n");
        $failures++;
        continue;
    }

    $schemaPath = $metaDir . '/' . $schemaToMetaFile[$schemaName];
    $cmd = escapeshellarg(PHP_BINARY)
        . ' '
        . escapeshellarg($validateScript)
        . ' '
        . escapeshellarg($schemaPath)
        . ' '
        . escapeshellarg($filePath);

    $output = [];
    $exitCode = 0;
    exec($cmd, $output, $exitCode);

    if ($exitCode === 0) {
        echo "[OK] {$relativePath} ({$schemaName})\n";
        $passed++;
        continue;
    }

    fwrite(STDERR, "[FAIL] {$relativePath} ({$schemaName})\n");
    foreach ($output as $line) {
        fwrite(STDERR, "  {$line}\n");
    }
    $failures++;
}

echo "\nSummary: {$passed}/{$total} passed, {$failures} failed.\n";
exit($failures > 0 ? 1 : 0);
