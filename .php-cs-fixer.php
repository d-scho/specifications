<?php

$finder = new PhpCsFixer\Finder()
    ->in(__DIR__)
;

return new PhpCsFixer\Config()
    ->setRules([
        'concat_space' => ['spacing' => 'one'],
        'php_unit_method_casing' => ['case' => 'snake_case'],
        'phpdoc_align' => ['align' => 'left'],
        'trailing_comma_in_multiline' => [
            'elements' => [
                'arrays',
                'arguments',
                'parameters',
            ],
        ],
    ])
    ->setFinder($finder)
;
