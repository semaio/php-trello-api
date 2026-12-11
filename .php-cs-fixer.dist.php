<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;

$finder = new Finder()
    ->in([__DIR__.'/src', __DIR__.'/tests'])
    ->append([__FILE__]);

return new Config()
    ->setParallelConfig(ParallelConfigFactory::detect())
    // PHP-CS-Fixer lags behind new PHP releases; CI runs it on the lowest supported PHP version.
    ->setUnsupportedPhpVersionAllowed(true)
    ->setRiskyAllowed(true)
    ->setFinder($finder)
    ->setRules([
        '@PSR12' => true,
        'array_syntax' => ['syntax' => 'short'],
        'class_attributes_separation' => ['elements' => ['property' => 'one', 'method' => 'one']],
        'compact_nullable_type_declaration' => true,
        'concat_space' => ['spacing' => 'none'],
        'declare_strict_types' => true,
        'general_phpdoc_annotation_remove' => ['annotations' => ['copyright', 'category']],
        'method_argument_space' => ['on_multiline' => 'ensure_fully_multiline'],
        'modernize_types_casting' => true,
        'no_superfluous_phpdoc_tags' => true,
        'no_unused_imports' => true,
        'no_useless_return' => true,
        'nullable_type_declaration_for_default_null_value' => true,
        'ordered_imports' => true,
        'php_unit_construct' => true,
        'php_unit_dedicate_assert' => ['target' => 'newest'],
        'php_unit_dedicate_assert_internal_type' => true,
        'php_unit_mock' => true,
        'php_unit_mock_short_will_return' => true,
        'phpdoc_order' => true,
        'trailing_comma_in_multiline' => true,
        'void_return' => true,
    ]);
