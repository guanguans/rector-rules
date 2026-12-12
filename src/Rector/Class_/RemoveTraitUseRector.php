<?php

/** @noinspection PhpMultipleClassDeclarationsInspection */
declare(strict_types=1);

/**
 * Copyright (c) 2025-2026 guanguans<ityaozm@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * @see https://github.com/guanguans/rector-rules
 */

namespace Guanguans\RectorRules\Rector\Class_;

use Guanguans\RectorRules\Rector\AbstractRector;
use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Trait_;
use PhpParser\Node\Stmt\TraitUse;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Webmozart\Assert\Assert;

/**
 * @see \Guanguans\RectorRulesTests\Rector\Class_\RemoveTraitUseRector\RemoveTraitUseRectorTest
 */
final class RemoveTraitUseRector extends AbstractRector implements ConfigurableRectorInterface
{
    /** @var list<string> */
    private array $traitsToRemove = [];

    /**
     * @return list<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [Class_::class, Trait_::class];
    }

    /**
     * @param \PhpParser\Node\Stmt\Class_|\PhpParser\Node\Stmt\Trait_ $node
     */
    public function refactor(Node $node): ?Node
    {
        $hasChanged = false;

        foreach ($node->stmts as $key => $stmt) {
            if (! $stmt instanceof TraitUse) {
                continue;
            }

            foreach ($stmt->traits as $traitKey => $trait) {
                if (! $this->isNames($trait, $this->traitsToRemove)) {
                    continue;
                }

                unset($stmt->traits[$traitKey]);
                $hasChanged = true;
            }

            // remove empty trait uses
            if ([] === $stmt->traits) {
                unset($node->stmts[$key]);
            }
        }

        if ($hasChanged) {
            return $node;
        }

        return null;
    }

    /**
     * @param list<mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        Assert::allString($configuration);

        $this->traitsToRemove = $configuration;
    }

    /**
     * @throws \Symplify\RuleDocGenerator\Exception\ShouldNotHappenException
     *
     * @return list<\Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample>
     */
    protected function codeSamples(): array
    {
        return [
            new ConfiguredCodeSample(
                <<<'PHP'
                    /** @noinspection ALL */
                    namespace Guanguans\RectorRulesTests\Rector\Class_\RemoveTraitUseRector\Fixture;

                    use Guanguans\RectorRulesTests\Rector\Class_\RemoveTraitUseRector\Source\TraitToBeRemoved;

                    class SomeClass
                    {
                        use TraitToBeRemoved;
                    }
                    PHP,
                <<<'PHP'
                    /** @noinspection ALL */
                    namespace Guanguans\RectorRulesTests\Rector\Class_\RemoveTraitUseRector\Fixture;

                    use Guanguans\RectorRulesTests\Rector\Class_\RemoveTraitUseRector\Source\TraitToBeRemoved;

                    class SomeClass
                    {
                    }
                    PHP,
                [\Guanguans\RectorRulesTests\Rector\Class_\RemoveTraitUseRector\Source\TraitToBeRemoved::class]
            ),
        ];
    }
}
