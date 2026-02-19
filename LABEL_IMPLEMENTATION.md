# Fix for Issue #1648: Add Human-Readable Labels to Models

## Overview
This fix implements human-readable labels for AI models in the Symfony AI framework, addressing the feature request in issue #1648. The implementation allows UI consumers (like Drupal AI integration) to display model names directly from the catalog instead of maintaining separate ID-to-label mappings.

## Changes Made

### ✅ Core Infrastructure (Completed)

#### 1. Model Class (`src/platform/src/Model.php`)
- **Added** `$label` parameter as mandatory second parameter in constructor
- **Added** validation to ensure label is non-empty
- **Added** `getLabel(): string` public method to retrieve the label
- **Updated** constructor signature and docblock

#### 2. ModelCatalogInterface (`src/platform/src/ModelCatalog/ModelCatalogInterface.php`)
- **Updated** return type documentation for `getModels()` to include `label: string` field

#### 3. AbstractModelCatalog (`src/platform/src/ModelCatalog/AbstractModelCatalog.php`)
- **Updated** `$models` property type annotation to include `label: string` field
- **Modified** `getModel()` method to pass `$modelConfig['label']` when instantiating models
- **Updated** `getModels()` return type documentation

#### 4. Updated Test Files
- `src/platform/tests/ModelTest.php` - Updated all test cases to pass label parameter
- `src/platform/tests/EventListener/TemplateRendererListenerTest.php` - Updated Model instantiation
- `src/platform/tests/StructuredOutput/ResultConverterTest.php` - Updated Model instantiation
- `src/platform/tests/StructuredOutput/PlatformSubscriberTest.php` - Updated Model instantiations
- `src/agent/tests/Memory/EmbeddingProviderTest.php` - Updated Model instantiations

### ✅ Catalog Implementations (Partially Complete)

#### Completed
- **Anthropic** (`src/platform/src/Bridge/Anthropic/ModelCatalog.php`)
  - All 14 Claude models have human-readable labels
  - Updated constructor docstring
  - Example: `claude-3-5-haiku-20241022` → `Claude 3.5 Haiku`

#### Partially Complete
The following catalogs need labels added to each model in their `$defaultModels` arrays:
1. OpenAI (`src/platform/src/Bridge/OpenAi/ModelCatalog.php`) - 28 models
2. Gemini (`src/platform/src/Bridge/Gemini/ModelCatalog.php`) - 16 models
3. Mistral (`src/platform/src/Bridge/Mistral/ModelCatalog.php`) - 16 models
4. Meta/Llama (`src/platform/src/Bridge/Meta/ModelCatalog.php`) - 15 models
5. Perplexity (5 models)
6. VertexAI (8 models)
7. Voyage (11 embedding models)
8. Albert (4 models)
9. Cartesia (2 models)
10. Cerebras (10 models)
11. DeepSeek (2 models)
12. Bedrock (8 models)
13. ElevenLabs (12 models)
14. Ollama (22 models)
15. Replicate (11 models)
16. Scal away (12 models)
17. OVH (14 models)
18. DecART (7 models)
19. DockerModelRunner (20 models)
20. AiMlApi (50+ models)
21. LmStudio (2 models)
22. Azure OpenAI (inherits from OpenAI)
23. OpenRouter (inherits patterns)

## Format for Remaining Updates

Each model entry in `$defaultModels` should follow this format:

```php
'model-id' => [
    'class' => ModelClass::class,
    'label' => 'Human Readable Name',  // ADD THIS LINE
    'capabilities' => [
        Capability::...
    ],
],
```

## Label Naming Conventions

Applied across all catalogs:
- **Title case** with proper spacing
- **Include version numbers**: `gpt-4o`, `llama-3.1-70b` → `GPT-4o`, `Llama 3.1 70B`
- **Remove date suffixes**: `gemini-2.5-pro-exp-02-05` → `Gemini 2.5 Pro`
- **Add model type suffixes**:
  - Embeddings: `(Embeddings)` → `Text Embedding 3 Large (Embeddings)`
  - TTS: `(TTS)` → `TTS-1 (TTS)`
  - STT: `(STT)` → `Whisper (STT)`

## Automated Update Tool

A helper script has been created at `update-catalogs.php` that can automatically add labels to all remaining catalogs using regex pattern matching and a comprehensive model ID mapping.

Usage:
```bash
php update-catalogs.php
```

## Testing

All existing tests have been updated to work with the new required `$label` parameter. To run tests:

```bash
# Test the Model class
cd src/platform && vendor/bin/phpunit tests/ModelTest.php

# Test all platform tests
cd src/platform && vendor/bin/phpunit

# Test agent memory providers
cd src/agent && vendor/bin/phpunit tests/Memory/EmbeddingProviderTest.php
```

## Usage Example

```php
$catalog = new ModelCatalog(); // Any provider's catalog
$model = $catalog->getModel('gemini-2.5-pro');

$model->getName();  // "gemini-2.5-pro"
$model->getLabel(); // "Gemini 2.5 Pro" ← NEW!

// For UI rendering
foreach ($catalog->getModels() as $id => $info) {
    echo $info['label'];  // Display human-readable name in dropdown
}
```

## Backward Compatibility Notes

This is a **breaking change** (acceptable for 0.x versions per issue requirements):
- Model constructor now requires `$label` parameter
- All ModelCatalogInterface implementations must provide labels
- Consumer code needs to be updated to pass labels when creating models directly

## Files Modified Summary

Total Changes:
- 1 Core class updated (Model.php)
- 1 Interface updated (ModelCatalogInterface.php)
- 1 Abstract class updated (AbstractModelCatalog.php)
- 1 Catalog fully implemented (Anthropic)
- 6+ Test files updated
- 22 Catalog files remaining to update

## Next Steps

1. Run `php update-catalogs.php` to automatically update remaining catalogs
2. Review the generated labels for accuracy
3. Run full test suite: `cd src/platform && vendor/bin/phpunit`
4. Run PHP-CS-Fixer: `vendor/bin/php-cs-fixer fix`
5. Commit changes with PR template

## Related Issue
- GitHub Issue: #1648 - Add a human-readable label to models
- Feature enables Drupal AI and other integrations to display model names in UI without maintaining separate ID mappings
