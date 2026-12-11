<?php

declare(strict_types=1);

/**
 * Copyright (c) 2025-2026 guanguans<ityaozm@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * @see https://github.com/guanguans/rector-rules
 */

use ShipMonk\ComposerDependencyAnalyser\Config\Configuration;
use ShipMonk\ComposerDependencyAnalyser\Config\ErrorType;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;

return (new Configuration)
    // ->addPathsToScan([__DIR__.'/config/'], false)
    ->addPathsToExclude([
        __DIR__.'/src/Support/ComposerScripts.php',
        __DIR__.'/tests/',
    ])
    ->ignoreUnknownClasses([
        // CodeSample::class,
    ])
    /** @see \ShipMonk\ComposerDependencyAnalyser\Analyser::CORE_EXTENSIONS */
    ->ignoreErrorsOnExtensions(
        [
            'ext-ctype',
        ],
        [ErrorType::SHADOW_DEPENDENCY],
    )
    ->ignoreErrorsOnPackageAndPaths(
        'guzzlehttp/guzzle',
        [__DIR__.'/src/Rector/Scalar/StringToClassConstantOfRequestOptionsRector.php'],
        [ErrorType::DEV_DEPENDENCY_IN_PROD]
    )
    ->ignoreErrorsOnPackageAndPaths(
        'symfony/console',
        [__DIR__.'/src/Support/SymfonyStyleFactory.php'],
        [ErrorType::SHADOW_DEPENDENCY]
    )
    ->ignoreErrorsOnPackageAndPaths(
        'symfony/http-foundation',
        [__DIR__.'/src/Rector/Scalar/ScalarValueToConstFetchOfResponseRector.php'],
        [ErrorType::DEV_DEPENDENCY_IN_PROD]
    )
    ->ignoreErrorsOnPackageAndPaths(
        'nette/utils',
        [__DIR__.'/src/Rector/StaticCall/RenameStaticMethodRector.php'],
        [ErrorType::DEV_DEPENDENCY_IN_PROD]
    )
    ->ignoreErrorsOnPackages(
        [
            /**
             * @see https://github.com/rectorphp/rector-src/blob/main/scoper.php
             * @see vendor/rector/rector/vendor/
             * @see vendor/rector/rector/vendor/symfony/
             */
            'illuminate/collections',
            'nikic/php-parser',
            'phpstan/phpdoc-parser',
            'phpstan/phpstan',
        ],
        [ErrorType::SHADOW_DEPENDENCY]
    );
