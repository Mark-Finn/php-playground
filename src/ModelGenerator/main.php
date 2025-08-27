<?php

require __DIR__ . '/../../vendor/autoload.php';

use PHPModelGenerator\Model\GeneratorConfiguration;
use PHPModelGenerator\ModelGenerator;
use PHPModelGenerator\SchemaProvider\RecursiveDirectoryProvider;

$config = (new GeneratorConfiguration())
    ->setNamespacePrefix('Mark\PhpPlayground\ModelGenerator\Model');
$generator = (new ModelGenerator())
    ->generateModels(new RecursiveDirectoryProvider(__DIR__ . '/../schema'), __DIR__ . '/Model');