<!--- BEGIN HEADER -->
# Changelog

All notable changes to this project will be documented in this file.
<!--- END HEADER -->

<a name="unreleased"></a>
## [Unreleased]


<a name="1.10.12"></a>
## [1.10.12] - 2026-12-12
### ✨ Features
- **Rector:** add RemoveTraitUseRector to remove specified traits ([a1f47b0](https://github.com/guanguans/rector-rules/commit/a1f47b0))


<a name="1.10.11"></a>
## [1.10.11] - 2026-12-12
### 💅 Code Refactorings
- **style:** extract SymfonyStyleFactory with TTY detection ([ddefd28](https://github.com/guanguans/rector-rules/commit/ddefd28))


<a name="1.10.10"></a>
## [1.10.10] - 2026-11-27
### 💅 Code Refactorings
- **Support:** handle classes in skip constants logic ([cd30d9b](https://github.com/guanguans/rector-rules/commit/cd30d9b))


<a name="1.10.9"></a>
## [1.10.9] - 2026-11-27
### 💅 Code Refactorings
- **config:** simplify file pattern for inspection rules ([aa66c93](https://github.com/guanguans/rector-rules/commit/aa66c93))


<a name="1.10.8"></a>
## [1.10.8] - 2026-11-27
### 💅 Code Refactorings
- **Utils:** replace reduce with map for collection transformations ([86a957e](https://github.com/guanguans/rector-rules/commit/86a957e))
- **value-object:** migrate from Rector to local value objects ([3da3c28](https://github.com/guanguans/rector-rules/commit/3da3c28))


<a name="1.10.7"></a>
## [1.10.7] - 2026-11-24
### 💅 Code Refactorings
- **Support:** remove unused parameter from psrNamespaces method ([b324a1c](https://github.com/guanguans/rector-rules/commit/b324a1c))


<a name="1.10.6"></a>
## [1.10.6] - 2026-11-23
### ✨ Features
- **Rector:** Add new rector rules for improved code quality ([c7d8597](https://github.com/guanguans/rector-rules/commit/c7d8597))

### 🐞 Bug Fixes
- **support:** add composer dump-autoload hint to reflection error ([29fa7f8](https://github.com/guanguans/rector-rules/commit/29fa7f8))

### 💅 Code Refactorings
- **Rector:** Change configuration method to abstract ([d011432](https://github.com/guanguans/rector-rules/commit/d011432))
- **scalar:** use Utils helper for request options configuration ([9f16425](https://github.com/guanguans/rector-rules/commit/9f16425))
- **support:** add Rector config helper methods to Utils ([871d638](https://github.com/guanguans/rector-rules/commit/871d638))


<a name="1.10.5"></a>
## [1.10.5] - 2026-11-10
### 🐞 Bug Fixes
- **Rector:** Enhance proxy rector configuration handling ([9000b4e](https://github.com/guanguans/rector-rules/commit/9000b4e))


<a name="1.10.4"></a>
## [1.10.4] - 2026-11-08
### 🐞 Bug Fixes
- **composer:** Update dependencies for compatibility and improvements ([a20c34c](https://github.com/guanguans/rector-rules/commit/a20c34c))


<a name="1.10.3"></a>
## [1.10.3] - 2026-10-29
### 🐞 Bug Fixes
- **Rector:** Improve handling of class existence checks ([d55e049](https://github.com/guanguans/rector-rules/commit/d55e049))


<a name="1.10.2"></a>
## [1.10.2] - 2026-10-29
### 🐞 Bug Fixes
- **Rector:** Correct type handling in param docblock updates ([adaf3ee](https://github.com/guanguans/rector-rules/commit/adaf3ee))


<a name="1.10.1"></a>
## [1.10.1] - 2026-10-27
### ✨ Features
- **Rector:** Add additional options to request handling ([333389b](https://github.com/guanguans/rector-rules/commit/333389b))


<a name="1.10.0"></a>
## [1.10.0] - 2026-10-27
### ✨ Features
- **Rector:** Add RenameStaticMethodRector for static method renaming ([d2cb5d2](https://github.com/guanguans/rector-rules/commit/d2cb5d2))
- **Rector:** Add FuncCallToStaticCallRector for function call transformation ([b8c01fb](https://github.com/guanguans/rector-rules/commit/b8c01fb))
- **Rector:** Introduce RuleDefinitionPatch for enhanced rule documentation ([c330494](https://github.com/guanguans/rector-rules/commit/c330494))
- **Rector:** Add StringToClassConstantRector for string conversion ([e5e6184](https://github.com/guanguans/rector-rules/commit/e5e6184))
- **bootstrap:** Add bootstrap file for PHPUnit configuration ([7b66a1e](https://github.com/guanguans/rector-rules/commit/7b66a1e))

### 🐞 Bug Fixes
- **Rector:** Update PHP version constants for array handling ([50f1069](https://github.com/guanguans/rector-rules/commit/50f1069))


<a name="1.9.2"></a>
## [1.9.2] - 2026-10-12
### ✨ Features
- **Rector:** Add RenameStaticMethodRector for Str class UUID handling ([2463869](https://github.com/guanguans/rector-rules/commit/2463869))


<a name="1.9.1"></a>
## [1.9.1] - 2026-10-12
### ✨ Features
- **Rector:** Implement configurable exception handling in StringToClassConstantOfRequestOptionsRector ([7ee1040](https://github.com/guanguans/rector-rules/commit/7ee1040))
- **Rector:** Enhance ScalarValueToConstFetchOfResponseRector configuration ([29cb24b](https://github.com/guanguans/rector-rules/commit/29cb24b))


<a name="1.9.0"></a>
## [1.9.0] - 2026-10-11
### ✨ Features
- **AddSensitiveParameterAttributeRector:** Implement SensitiveParameter attribute handling ([addba39](https://github.com/guanguans/rector-rules/commit/addba39))
- **ArraySpreadInsteadOfArrayMergeRector:** Implement array_merge to spread operator conversion ([643e322](https://github.com/guanguans/rector-rules/commit/643e322))
- **JsonThrowOnErrorRector:** Add JSON_THROW_ON_ERROR handling for json_encode and json_decode ([397d2be](https://github.com/guanguans/rector-rules/commit/397d2be))
- **Rector:** Add StringToClassConstantOfResponseRector ([7452c48](https://github.com/guanguans/rector-rules/commit/7452c48))
- **Rector:** Add StringToClassConstantOfRequestOptionsRector ([f706041](https://github.com/guanguans/rector-rules/commit/f706041))
- **RemoveAnnotationRector:** Implement rector to remove specified annotations ([0d4e39a](https://github.com/guanguans/rector-rules/commit/0d4e39a))
- **ScalarValueToConstFetchRector:** Add rector to replace scalar values with ConstFetch ([e18aa71](https://github.com/guanguans/rector-rules/commit/e18aa71))
- **config:** Integrate ScalarValueToConstFetchRector in rector configuration ([90d5293](https://github.com/guanguans/rector-rules/commit/90d5293))
- **config:** Reorder rector rules for improved clarity ([e90f580](https://github.com/guanguans/rector-rules/commit/e90f580))
- **config:** Register ParentConnectingVisitor in rector configuration ([4a96844](https://github.com/guanguans/rector-rules/commit/4a96844))

### 🐞 Bug Fixes
- **UpdateRectorCodeSamples:** Enhance handling of class constants ([ef8d05c](https://github.com/guanguans/rector-rules/commit/ef8d05c))
- **composer.json:** Update ergebnis dependencies and adjust script limits ([7b82490](https://github.com/guanguans/rector-rules/commit/7b82490))

### 💅 Code Refactorings
- **PrivateToProtectedVisibilityForTraitRector:** Optimize visibility change logic - Store original flags before changing visibility to PROTECTED. - Return the node only if the visibility change occurred, improving efficiency. ([0c10d70](https://github.com/guanguans/rector-rules/commit/0c10d70))
- **rector.dist.php:** Simplify root files configuration ([12316e1](https://github.com/guanguans/rector-rules/commit/12316e1))

### 📦 Builds
- **deps-dev:** Update rector/jack requirement ([084a325](https://github.com/guanguans/rector-rules/commit/084a325))


<a name="1.8.3"></a>
## [1.8.3] - 2026-09-20
### 💅 Code Refactorings
- **rector.dist.php:** Consolidate skip rules for rector configuration ([c6c032d](https://github.com/guanguans/rector-rules/commit/c6c032d))


<a name="1.8.2"></a>
## [1.8.2] - 2026-09-19
### ✨ Features
- **SortFileFirstStmtDocblockRector:** Enhance comment handling logic ([7774aa7](https://github.com/guanguans/rector-rules/commit/7774aa7))


<a name="1.8.1"></a>
## [1.8.1] - 2026-09-18
### 📦 Builds
- **qa:** Integrate ECS and PHP 8.5 tooling ([427bf21](https://github.com/guanguans/rector-rules/commit/427bf21))


<a name="1.8.0"></a>
## [1.8.0] - 2026-09-09
### ✨ Features
- **NodeVisitor:** Add ParentConnectingVisitor for parent node linking ([b82cec5](https://github.com/guanguans/rector-rules/commit/b82cec5))

### 💅 Code Refactorings
- **TestCase:** Remove unused PHPMock integration ([1160427](https://github.com/guanguans/rector-rules/commit/1160427))
- **config:** Comment out unused Rector rules and adjust error reporting ([f5fa171](https://github.com/guanguans/rector-rules/commit/f5fa171))

### 📦 Builds
- **deps:** Bump actions/stale from 10 to 11 ([d678944](https://github.com/guanguans/rector-rules/commit/d678944))
- **deps:** Bump actions/setup-node from 6 to 7 ([360cfd3](https://github.com/guanguans/rector-rules/commit/360cfd3))
- **deps:** Bump actions/cache from 5 to 6 ([f9d1578](https://github.com/guanguans/rector-rules/commit/f9d1578))
- **deps:** Bump actions/checkout from 6 to 7 ([12fa7a4](https://github.com/guanguans/rector-rules/commit/12fa7a4))
- **deps:** Bump codecov/codecov-action from 6 to 7 ([f7864f0](https://github.com/guanguans/rector-rules/commit/f7864f0))
- **deps:** Bump dependabot/fetch-metadata from 2 to 3 ([4215cfd](https://github.com/guanguans/rector-rules/commit/4215cfd))
- **deps-dev:** Update composer dependencies to latest versions - Bump ergebnis/composer-normalize to ^2.52 - Update guzzlehttp/guzzle to ^7.15 || ^8.0 - Update laravel/framework to ^12.69 || ^13.0 - Upgrade phpbench/phpbench to ^1.7 - Bump rector/rector to ^2.6 - Update symfony/polyfill-php81 to ^1.38 - Upgrade spaze/phpstan-disallowed-calls to ^4.14 - Update symplify/phpstan-rules to ^14.10 - Bump tomasvotruba/type-coverage to ^2.2 ([1de7d16](https://github.com/guanguans/rector-rules/commit/1de7d16))
- **deps-dev:** update Composer dependencies to latest versions ([d957fcc](https://github.com/guanguans/rector-rules/commit/d957fcc))
- **deps-dev:** Update rector/jack requirement || ^1.0 ([d658f29](https://github.com/guanguans/rector-rules/commit/d658f29))


<a name="1.7.2"></a>
## [1.7.2] - 2026-04-09
### 💅 Code Refactorings
- **RectorErrorException:** Improve method annotations and variable naming ([d432500](https://github.com/guanguans/rector-rules/commit/d432500))

### 📦 Builds
- **dependencies:** Update package versions in composer.json ([6c684d3](https://github.com/guanguans/rector-rules/commit/6c684d3))
- **deps:** Bump codecov/codecov-action from 5 to 6 ([bf1123d](https://github.com/guanguans/rector-rules/commit/bf1123d))

### 🤖 Continuous Integrations
- **config:** Update config files ([57f87e8](https://github.com/guanguans/rector-rules/commit/57f87e8))
- **config:** Update config files ([7472617](https://github.com/guanguans/rector-rules/commit/7472617))
- **config:** Update pest config files ([63fe302](https://github.com/guanguans/rector-rules/commit/63fe302))
- **config:** Update config files ([c8fdbc3](https://github.com/guanguans/rector-rules/commit/c8fdbc3))


<a name="1.7.1"></a>
## [1.7.1] - 2026-03-25
### ✨ Features
- **deps:** Add phpstan-rules and update existing dependencies ([2e1f7a4](https://github.com/guanguans/rector-rules/commit/2e1f7a4))

### 🤖 Continuous Integrations
- **config:** Update github config files ([0ac5c1e](https://github.com/guanguans/rector-rules/commit/0ac5c1e))
- **config:** Update config files ([3bddc11](https://github.com/guanguans/rector-rules/commit/3bddc11))


<a name="1.7.0"></a>
## [1.7.0] - 2026-03-18
### ✨ Features
- **deps:** Update dependencies for compatibility and improvements ([1f5ced0](https://github.com/guanguans/rector-rules/commit/1f5ced0))
- **proxy:** Add AbstractProxyRector class to facilitate proxy rector creation ([bd09d1e](https://github.com/guanguans/rector-rules/commit/bd09d1e))

### 🐞 Bug Fixes
- **config:** Add RemoveAnnotationRector rule with specific annotations ([f3f9139](https://github.com/guanguans/rector-rules/commit/f3f9139))
- **proxy:** Initialize RectorConfig in AbstractProxyRector constructor ([7cae1bb](https://github.com/guanguans/rector-rules/commit/7cae1bb))

### 💅 Code Refactorings
- **FuncCall:** Update RenameAppFunctionToResolveFunctionRector ([5e6c323](https://github.com/guanguans/rector-rules/commit/5e6c323))

### 📦 Builds
- **deps-dev:** Update shipmonk/dead-code-detector requirement || ^0.15 ([a4c4102](https://github.com/guanguans/rector-rules/commit/a4c4102))

### Pull Requests
- Merge pull request [#2](https://github.com/guanguans/rector-rules/issues/2) from guanguans/dependabot/composer/shipmonk/dead-code-detector-tw-0.14or-tw-0.15


<a name="1.6.3"></a>
## [1.6.3] - 2026-02-06
### 🐞 Bug Fixes
- **RenameGarbageParamName:** Improve detection of unused variables in function bodies ([b5f2a33](https://github.com/guanguans/rector-rules/commit/b5f2a33))
- **namespace:** Enhance comment handling in RemoveNamespaceRector ([200f20a](https://github.com/guanguans/rector-rules/commit/200f20a))


<a name="1.6.2"></a>
## [1.6.2] - 2026-02-05
### 🐞 Bug Fixes
- **file:** Improve function statement sorting logic for better accuracy ([dc37a35](https://github.com/guanguans/rector-rules/commit/dc37a35))
- **namespace:** Improve handling of comments and spacing in RemoveNamespaceRector ([aa20f21](https://github.com/guanguans/rector-rules/commit/aa20f21))


<a name="1.6.1"></a>
## [1.6.1] - 2026-02-02
### ✨ Features
- **rector:** Add driftingly-laravel configuration ([b548d7e](https://github.com/guanguans/rector-rules/commit/b548d7e))

### 💅 Code Refactorings
- **name:** Preserve enum member types during renaming ([0e5f03c](https://github.com/guanguans/rector-rules/commit/0e5f03c))
- **rename:** Update enum names to conventional case ([8779276](https://github.com/guanguans/rector-rules/commit/8779276))


<a name="1.6.0"></a>
## [1.6.0] - 2026-02-01
### ✨ Features
- **Rector:** Add PrivateToProtectedVisibilityForTraitRector ([e2df0d8](https://github.com/guanguans/rector-rules/commit/e2df0d8))

### 🐞 Bug Fixes
- **dependencies:** Update composer dependencies for compatibility ([e74aac6](https://github.com/guanguans/rector-rules/commit/e74aac6))
- **refactor:** Improve refactoring logic for function calls ([2bbd5a1](https://github.com/guanguans/rector-rules/commit/2bbd5a1))
- **rename:** Enhance parameter renaming logic for promoted variables ([7d80f74](https://github.com/guanguans/rector-rules/commit/7d80f74))


<a name="1.5.2"></a>
## [1.5.2] - 2026-01-22
### 🐞 Bug Fixes
- **rename:** Enhance renaming logic for class constants and methods ([2ebec01](https://github.com/guanguans/rector-rules/commit/2ebec01))
- **renaming:** Ensure scope attribute is set for variable nodes ([379d638](https://github.com/guanguans/rector-rules/commit/379d638))
- **symfony:** Update class existence check for Response ([a40a6d3](https://github.com/guanguans/rector-rules/commit/a40a6d3))


<a name="1.5.1"></a>
## [1.5.1] - 2026-01-21
### ✨ Features
- **guzzle:** Add Guzzle configuration for Rector ([2a5d837](https://github.com/guanguans/rector-rules/commit/2a5d837))
- **renaming:** Add RenameAppFunctionToResolveFunctionRector ([57196c2](https://github.com/guanguans/rector-rules/commit/57196c2))
- **set:** Add Pest testing set configuration ([8496097](https://github.com/guanguans/rector-rules/commit/8496097))


<a name="1.5.0"></a>
## [1.5.0] - 2026-01-21
### ✨ Features
- **config:** Add Laravel configuration files for version 8.0 and 9.0 ([b7efd3e](https://github.com/guanguans/rector-rules/commit/b7efd3e))
- **refactor:** Add RenameGarbageVariableNameRector class ([4573a65](https://github.com/guanguans/rector-rules/commit/4573a65))

### 💅 Code Refactorings
- **RenameGarbageVariableNameRector:** Improve parameter name handling ([6194e51](https://github.com/guanguans/rector-rules/commit/6194e51))
- **docblock:** Simplify parameter names in closures ([f168f2d](https://github.com/guanguans/rector-rules/commit/f168f2d))
- **name:** Rename PsrNameRector to ConventionalCaseNameRector ([c751fd7](https://github.com/guanguans/rector-rules/commit/c751fd7))
- **rules:** Rename rule from RenameGarbageVariableNameRector to RenameGarbageParamNameRector ([76ec726](https://github.com/guanguans/rector-rules/commit/76ec726))


<a name="1.4.2"></a>
## [1.4.2] - 2026-01-19
### ✨ Features
- **set:** Add PHPBENCH set configuration ([5136cf1](https://github.com/guanguans/rector-rules/commit/5136cf1))


<a name="1.4.1"></a>
## [1.4.1] - 2026-01-19
### 🐞 Bug Fixes
- **UpdatePHPStanMethodNodeParamDocblockFromNodeTypesRector:** Swap method retrieval order in UpdatePHPStanMethodNodeParamDocblockFromNodeTypesRector ([12cdfea](https://github.com/guanguans/rector-rules/commit/12cdfea))


<a name="1.4.0"></a>
## [1.4.0] - 2026-01-19
### ✨ Features
- **class:** Add UpdatePHPStanMethodNodeParamDocblockFromNodeTypesRector ([4b0c168](https://github.com/guanguans/rector-rules/commit/4b0c168))
- **class:** Add UpdateClassMethodNodeParamDocblockFromNodeTypesRector ([1a40dae](https://github.com/guanguans/rector-rules/commit/1a40dae))

### 📖 Documents
- Update project description for clarity ([e3894b3](https://github.com/guanguans/rector-rules/commit/e3894b3))

### 💅 Code Refactorings
- **class:** Rename UpdateRectorRefactorParamDocblockFromNodeTypesRector ([7d2003e](https://github.com/guanguans/rector-rules/commit/7d2003e))
- **rule:** Rename and restructure ForbiddenSideEffectsRule ([6a20b41](https://github.com/guanguans/rector-rules/commit/6a20b41))


<a name="1.3.0"></a>
## [1.3.0] - 2026-01-14
### ✨ Features
- **array:** Add SortListItemOfSameTypeRector for sorting array items ([202e6e4](https://github.com/guanguans/rector-rules/commit/202e6e4))

### 🐞 Bug Fixes
- **array:** Remove unnecessary Collection dependency and improve key check ([7e70eef](https://github.com/guanguans/rector-rules/commit/7e70eef))

### 📖 Documents
- **README:** Update usage example in README ([0e00f3d](https://github.com/guanguans/rector-rules/commit/0e00f3d))

### 💅 Code Refactorings
- **SetList:** Rename all.php to common.php and add rector.php ([3b9fea3](https://github.com/guanguans/rector-rules/commit/3b9fea3))
- **array:** Improve array item handling in SortListItemOfSameTypeRector ([60baf4a](https://github.com/guanguans/rector-rules/commit/60baf4a))
- **array:** Rename sort_callback to sort_comparator and add sort_direction ([ffb87fb](https://github.com/guanguans/rector-rules/commit/ffb87fb))
- **array:** Replace strcmp with spaceship operator for comparisons ([64095a5](https://github.com/guanguans/rector-rules/commit/64095a5))
- **common:** Remove unused imports and update README example ([e7ee465](https://github.com/guanguans/rector-rules/commit/e7ee465))


<a name="1.2.1"></a>
## [1.2.1] - 2026-01-10
### ✨ Features
- **exception:** Add RectorError class for handling exceptions ([d3db14f](https://github.com/guanguans/rector-rules/commit/d3db14f))

### 💅 Code Refactorings
- **RenameToPsrNameRector:** Simplify renamer logic ([a291079](https://github.com/guanguans/rector-rules/commit/a291079))
- **RenameToPsrNameRector:** Simplify instance checks for UseItem ([b9604e4](https://github.com/guanguans/rector-rules/commit/b9604e4))


<a name="1.2.0"></a>
## [1.2.0] - 2026-01-09
### ✨ Features
- **File:** Add SortFuncDefinitionsRector ([b8c3a1b](https://github.com/guanguans/rector-rules/commit/b8c3a1b))
- **config:** Add configuration files for Rector rules ([2a4c3bb](https://github.com/guanguans/rector-rules/commit/2a4c3bb))

### 💅 Code Refactorings
- **File:** Improve sorting logic in SortFuncDefinitionsRector ([83e9f8b](https://github.com/guanguans/rector-rules/commit/83e9f8b))
- **RenameToPsrNameRector:** Improve return logic for node processing ([d199d62](https://github.com/guanguans/rector-rules/commit/d199d62))


<a name="1.1.0"></a>
## [1.1.0] - 2026-01-07
### ✨ Features
- **File:** Add SortFileNoinspectionDocblockRector ([a52c37c](https://github.com/guanguans/rector-rules/commit/a52c37c))

### 💅 Code Refactorings
- **Declare:** Rename AddNoinspectionDocblockToDeclareRector ([6c95725](https://github.com/guanguans/rector-rules/commit/6c95725))
- **UpdateRectorCodeSamplesFromFixturesRector:** Improve scope handling ([286baf0](https://github.com/guanguans/rector-rules/commit/286baf0))


<a name="1.0.1"></a>
## [1.0.1] - 2026-01-06
### ✨ Features
- **Class:** Add UpdateParameterTypeOfRectorRefactorMethodRector ([e687de1](https://github.com/guanguans/rector-rules/commit/e687de1))
- **Rector:** Add UpdateCodeSamplesRector for code sample updates ([d97c3dc](https://github.com/guanguans/rector-rules/commit/d97c3dc))

### 💅 Code Refactorings
- apply phpstan ([1ba240e](https://github.com/guanguans/rector-rules/commit/1ba240e))
- **tests:** Remove custom bootstrap and update test configuration ([af219bf](https://github.com/guanguans/rector-rules/commit/af219bf))
- **tests:** Remove unused tests and simplify logic ([b21d32f](https://github.com/guanguans/rector-rules/commit/b21d32f))

### ✅ Tests
- **rector:** Add testing for rector ([6d220c4](https://github.com/guanguans/rector-rules/commit/6d220c4))


<a name="1.0.0"></a>
## 1.0.0 - 2026-01-03
### 🎨 Styles
- **copyright:** Update copyright years to 2025-2026 in headers and LICENSE ([4e2c54f](https://github.com/guanguans/rector-rules/commit/4e2c54f))

### 💅 Code Refactorings
- apply inspection ([7cc9d1f](https://github.com/guanguans/rector-rules/commit/7cc9d1f))
- **AbstractRector:** Remove unused classes method and simplify logic ([6dcf116](https://github.com/guanguans/rector-rules/commit/6dcf116))
- **Contract:** Remove ThrowableContract and RuntimeException ([5e3dab9](https://github.com/guanguans/rector-rules/commit/5e3dab9))
- **Rector:** Improve node collection and remove unused code ([a3c069a](https://github.com/guanguans/rector-rules/commit/a3c069a))
- **RemoveNamespaceRector:** Simplify node collection logic ([f032aa8](https://github.com/guanguans/rector-rules/commit/f032aa8))
- **RenameToPsrNameRector:** Improve error handling and dependency injection ([0286737](https://github.com/guanguans/rector-rules/commit/0286737))

### ✅ Tests
- **rules:** Add RenameToPsrNameRector.php and associated tests ([3514b1d](https://github.com/guanguans/rector-rules/commit/3514b1d))
- **rules:** Add SimplifyListIndexRectorTest ([0d42551](https://github.com/guanguans/rector-rules/commit/0d42551))

### 📦 Builds
- **deps-dev:** Update rector/jack requirement || ^0.5 ([90cfd71](https://github.com/guanguans/rector-rules/commit/90cfd71))

### Pull Requests
- Merge pull request [#1](https://github.com/guanguans/rector-rules/issues/1) from guanguans/dependabot/composer/rector/jack-tw-0.4or-tw-0.5


[Unreleased]: https://github.com/guanguans/rector-rules/compare/1.10.12...HEAD
[1.10.12]: https://github.com/guanguans/rector-rules/compare/1.10.11...1.10.12
[1.10.11]: https://github.com/guanguans/rector-rules/compare/1.10.10...1.10.11
[1.10.10]: https://github.com/guanguans/rector-rules/compare/1.10.9...1.10.10
[1.10.9]: https://github.com/guanguans/rector-rules/compare/1.10.8...1.10.9
[1.10.8]: https://github.com/guanguans/rector-rules/compare/1.10.7...1.10.8
[1.10.7]: https://github.com/guanguans/rector-rules/compare/1.10.6...1.10.7
[1.10.6]: https://github.com/guanguans/rector-rules/compare/1.10.5...1.10.6
[1.10.5]: https://github.com/guanguans/rector-rules/compare/1.10.4...1.10.5
[1.10.4]: https://github.com/guanguans/rector-rules/compare/1.10.3...1.10.4
[1.10.3]: https://github.com/guanguans/rector-rules/compare/1.10.2...1.10.3
[1.10.2]: https://github.com/guanguans/rector-rules/compare/1.10.1...1.10.2
[1.10.1]: https://github.com/guanguans/rector-rules/compare/1.10.0...1.10.1
[1.10.0]: https://github.com/guanguans/rector-rules/compare/1.9.2...1.10.0
[1.9.2]: https://github.com/guanguans/rector-rules/compare/1.9.1...1.9.2
[1.9.1]: https://github.com/guanguans/rector-rules/compare/1.9.0...1.9.1
[1.9.0]: https://github.com/guanguans/rector-rules/compare/1.8.3...1.9.0
[1.8.3]: https://github.com/guanguans/rector-rules/compare/1.8.2...1.8.3
[1.8.2]: https://github.com/guanguans/rector-rules/compare/1.8.1...1.8.2
[1.8.1]: https://github.com/guanguans/rector-rules/compare/1.8.0...1.8.1
[1.8.0]: https://github.com/guanguans/rector-rules/compare/1.7.2...1.8.0
[1.7.2]: https://github.com/guanguans/rector-rules/compare/1.7.1...1.7.2
[1.7.1]: https://github.com/guanguans/rector-rules/compare/1.7.0...1.7.1
[1.7.0]: https://github.com/guanguans/rector-rules/compare/1.6.3...1.7.0
[1.6.3]: https://github.com/guanguans/rector-rules/compare/1.6.2...1.6.3
[1.6.2]: https://github.com/guanguans/rector-rules/compare/1.6.1...1.6.2
[1.6.1]: https://github.com/guanguans/rector-rules/compare/1.6.0...1.6.1
[1.6.0]: https://github.com/guanguans/rector-rules/compare/1.5.2...1.6.0
[1.5.2]: https://github.com/guanguans/rector-rules/compare/1.5.1...1.5.2
[1.5.1]: https://github.com/guanguans/rector-rules/compare/1.5.0...1.5.1
[1.5.0]: https://github.com/guanguans/rector-rules/compare/1.4.2...1.5.0
[1.4.2]: https://github.com/guanguans/rector-rules/compare/1.4.1...1.4.2
[1.4.1]: https://github.com/guanguans/rector-rules/compare/1.4.0...1.4.1
[1.4.0]: https://github.com/guanguans/rector-rules/compare/1.3.0...1.4.0
[1.3.0]: https://github.com/guanguans/rector-rules/compare/1.2.1...1.3.0
[1.2.1]: https://github.com/guanguans/rector-rules/compare/1.2.0...1.2.1
[1.2.0]: https://github.com/guanguans/rector-rules/compare/1.1.0...1.2.0
[1.1.0]: https://github.com/guanguans/rector-rules/compare/1.0.1...1.1.0
[1.0.1]: https://github.com/guanguans/rector-rules/compare/1.0.0...1.0.1
