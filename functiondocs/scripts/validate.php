<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use Opis\JsonSchema\Validator;
use Opis\JsonSchema\Errors\ErrorFormatter;
use Symfony\Component\Yaml\Yaml;

if (($argc ?? 0) < 3) {
    $scriptName = basename($argv[0] ?? 'validate.php');
    fwrite(STDERR, "Usage: php {$scriptName} <schema-meta-reference.yaml> <file-to-validate.yaml>\n");
    fwrite(STDERR, "Example: php {$scriptName} docs/meta/entity.yaml docs/theseus/beings/thesis.yaml\n");
    exit(2);
}

$schemaPath = $argv[1];
$dataPath   = $argv[2];

if (!is_file($schemaPath)) {
    fwrite(STDERR, "Schema file not found: {$schemaPath}\n");
    exit(2);
}

if (!is_file($dataPath)) {
    fwrite(STDERR, "Data file not found: {$dataPath}\n");
    exit(2);
}

$schemaArray = Yaml::parseFile($schemaPath);
$dataArray   = Yaml::parseFile($dataPath);

// Opis works best with objects (not associative arrays)
$schema = json_decode(json_encode($schemaArray));
$data   = json_decode(json_encode($dataArray));

$validator = new Validator();
$result = $validator->validate($data, $schema);

if ($result->isValid()) {
    echo "VALID\n";
    exit(0);
}

echo "INVALID\n";
$formatter = new ErrorFormatter();
print_r($formatter->format($result->error(), true));
exit(1);
