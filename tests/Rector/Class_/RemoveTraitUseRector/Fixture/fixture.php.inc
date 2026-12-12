<?php

/** @noinspection ALL */
namespace Guanguans\RectorRulesTests\Rector\Class_\RemoveTraitUseRector\Fixture;

use Guanguans\RectorRulesTests\Rector\Class_\RemoveTraitUseRector\Source\TraitToBeRemoved;

class SomeClass
{
    use TraitToBeRemoved;
}

?>
-----
<?php

/** @noinspection ALL */
namespace Guanguans\RectorRulesTests\Rector\Class_\RemoveTraitUseRector\Fixture;

use Guanguans\RectorRulesTests\Rector\Class_\RemoveTraitUseRector\Source\TraitToBeRemoved;

class SomeClass
{
}

?>
