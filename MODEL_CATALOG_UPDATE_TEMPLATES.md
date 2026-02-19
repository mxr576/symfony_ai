# Model Catalog Label Update Templates

Template patterns for efficiently adding labels to model catalogs.

---

## Template 1: Simple Static Catalog (Replace All Models)

Use this template for catalogs like Perplexity, Voyage, Cartesia, DeepSeek, etc.

```php
<?php

namespace Symfony\AI\Platform\Bridge\SomeProvider;

use Symfony\AI\Platform\Capability;
use Symfony\AI\Platform\ModelCatalog\AbstractModelCatalog;

final class ModelCatalog extends AbstractModelCatalog
{
    /**
     * @param array<string, array{class: string, label: string, capabilities: list<Capability>}> $additionalModels
     */
    public function __construct(array $additionalModels = [])
    {
        $defaultModels = [
            'model-id-1' => [
                'class' => Model::class,
                'label' => 'Human Readable Label 1',
                'capabilities' => [
                    Capability::INPUT_MESSAGES,
                    Capability::OUTPUT_TEXT,
                ],
            ],
            'model-id-2' => [
                'class' => Model::class,
                'label' => 'Human Readable Label 2',
                'capabilities' => [
                    Capability::INPUT_MESSAGES,
                    Capability::OUTPUT_TEXT,
                    Capability::EMBEDDINGS,
                ],
            ],
        ];

        $this->models = array_merge($defaultModels, $additionalModels);
    }
}
```

---

## Template 2: Catalog with Multiple Model Types

Use this for catalogs like OpenAI, Gemini, etc. that have multiple model types.

```php
<?php

namespace Symfony\AI\Platform\Bridge\SomeProvider;

use Symfony\AI\Platform\Capability;
use Symfony\AI\Platform\ModelCatalog\AbstractModelCatalog;

final class ModelCatalog extends AbstractModelCatalog
{
    /**
     * @param array<string, array{class: string, label: string, capabilities: list<Capability>}> $additionalModels
     */
    public function __construct(array $additionalModels = [])
    {
        $defaultModels = [
            // Chat models
            'chat-model-1' => [
                'class' => ChatModel::class,
                'label' => 'Chat Model Label',
                'capabilities' => [
                    Capability::INPUT_MESSAGES,
                    Capability::OUTPUT_TEXT,
                    Capability::OUTPUT_STREAMING,
                ],
            ],

            // Embedding models
            'embedding-model-1' => [
                'class' => EmbeddingsModel::class,
                'label' => 'Embedding Model Label (Embeddings)',
                'capabilities' => [
                    Capability::INPUT_TEXT,
                    Capability::EMBEDDINGS,
                ],
            ],

            // Speech models
            'speech-model-1' => [
                'class' => SpeechModel::class,
                'label' => 'Speech Model Label (TTS)',
                'capabilities' => [
                    Capability::INPUT_TEXT,
                    Capability::OUTPUT_AUDIO,
                    Capability::TEXT_TO_SPEECH,
                ],
            ],
        ];

        $this->models = array_merge($defaultModels, $additionalModels);
    }
}
```

---

## Template 3: Large Catalog with Comments

Use for catalogs like Bedrock, AiMlApi, Ollama with many models.

```php
<?php

namespace Symfony\AI\Platform\Bridge\SomeProvider;

use Symfony\AI\Platform\Capability;
use Symfony\AI\Platform\ModelCatalog\AbstractModelCatalog;

final class ModelCatalog extends AbstractModelCatalog
{
    /**
     * @param array<string, array{class: string, label: string, capabilities: list<Capability>}> $additionalModels
     */
    public function __construct(array $additionalModels = [])
    {
        $defaultModels = [
            // Tier 1: Premium/Latest
            'premium-model-1' => [
                'class' => Model::class,
                'label' => 'Premium Model Label',
                'capabilities' => [
                    Capability::INPUT_MESSAGES,
                    Capability::OUTPUT_TEXT,
                    Capability::TOOL_CALLING,
                ],
            ],

            // Tier 2: Standard
            'standard-model-1' => [
                'class' => Model::class,
                'label' => 'Standard Model Label',
                'capabilities' => [
                    Capability::INPUT_MESSAGES,
                    Capability::OUTPUT_TEXT,
                ],
            ],

            // Tier 3: Lightweight
            'lite-model-1' => [
                'class' => Model::class,
                'label' => 'Lite Model Label',
                'capabilities' => [
                    Capability::INPUT_MESSAGES,
                    Capability::OUTPUT_TEXT,
                ],
            ],

            // Embeddings
            'embedding-model-1' => [
                'class' => EmbeddingsModel::class,
                'label' => 'Embedding Model Label (Embeddings)',
                'capabilities' => [
                    Capability::INPUT_TEXT,
                    Capability::EMBEDDINGS,
                ],
            ],
        ];

        $this->models = array_merge($defaultModels, $additionalModels);
    }
}
```

---

## Update Checklist per Catalog

### OpenAi/ModelCatalog.php

**Search and replace pattern:**
```
'gpt-4o' => [
    'class' => Gpt::class,
```

**Replace with:**
```
'gpt-4o' => [
    'class' => Gpt::class,
    'label' => 'GPT 4o',
```

**Repeat for each model in the mapping.**

---

### Gemini/ModelCatalog.php

**Pattern:** All 17 embeddings models need labels

Models needing labels:
- gemini-3-flash-preview
- gemini-3-pro-preview
- gemini-3-pro-image-preview
- gemini-2.5-flash-image
- gemini-2.5-flash
- gemini-2.5-pro
- gemini-2.5-flash-lite
- gemini-2.0-flash
- gemini-2.0-pro-exp-02-05
- gemini-2.0-flash-lite-preview-02-05
- gemini-2.0-flash-thinking-exp-01-21
- gemini-1.5-flash
- gemini-2.5-flash-preview-tts
- gemini-2.5-pro-preview-tts
- gemini-embedding-exp-03-07
- text-embedding-004
- embedding-001

---

### Mistral/ModelCatalog.php

**Pattern:** 16 models (15 chat + 1 embedding)

All models:
1. codestral-latest
2. devstral-medium-latest
3. devstral-small-latest
4. mistral-large-latest
5. mistral-medium-latest
6. mistral-small-latest
7. open-mistral-nemo
8. mistral-saba-latest
9. ministral-3b-latest
10. ministral-8b-latest
11. ministral-14b-latest
12. pixstral-large-latest
13. pixstral-12b-latest
14. voxtral-small-latest
15. voxtral-mini-latest
16. mistral-embed → Add "(Embeddings)" suffix

---

## Batch Processing Strategy

### Step 1: Prepare
```bash
# Create working branch
git checkout -b feature/add-model-labels

# Make a backup list of changes needed
echo "Files to update:" > CHANGES.txt
echo "1. OpenAi/ModelCatalog.php" >> CHANGES.txt
echo "2. Gemini/ModelCatalog.php" >> CHANGES.txt
# ... etc
```

### Step 2: Update per Catalog
```bash
# Example for OpenAi
# 1. Open src/platform/src/Bridge/OpenAi/ModelCatalog.php
# 2. For each model, add 'label' => '...' line
# 3. Save and move to next catalog
```

### Step 3: Quality Assurance
```bash
# After all updates
cd /workspaces/ai

# Format code
vendor/bin/php-cs-fixer fix src/platform/

# Run static analysis
cd src/platform && vendor/bin/phpstan analyse

# Run tests
vendor/bin/phpunit

# Check for errors
cd /workspaces/ai && vendor/bin/php-cs-fixer fix --dry-run --diff src/platform/
```

### Step 4: Commit
```bash
# Create meaningful commit message
git add src/platform/src/Bridge/*/ModelCatalog.php
git commit -m "Add label fields to model catalogs

- Added human-readable labels to 21 model catalogs
- Covers 300+ AI models from various providers
- Follows naming conventions with (Embeddings), (TTS), (STT) suffixes
- Includes chat models, embedding models, audio models, and video models

Catalogs updated:
- OpenAI (28 models)
- Google Gemini (17 models)
- Mistral (16 models)
- Meta Llama (15 models)
- Amazon Bedrock (18 models)
- Ollama (21 models)
- [... and 15 more]"
```

---

## Common Pitfalls & Solutions

### Pitfall 1: Inconsistent Casing
**Wrong:** `'gpt-4o' => ['label' => 'gpt 4o']`  
**Right:** `'gpt-4o' => ['label' => 'GPT 4o']`

### Pitfall 2: Missing Suffix for Special Models
**Wrong:** `'text-embedding-004' => ['label' => 'Text Embedding 004']`  
**Right:** `'text-embedding-004' => ['label' => 'Text Embedding 004 (Embeddings)']`

### Pitfall 3: Inconsistent Formatting
**Wrong:** Mixed quotes and spacing  
**Right:** Consistent formatting matching file style

### Pitfall 4: Array Structure
**Wrong:**
```php
'model' => [
    'class' => Model::class,
    'label' => 'Label',  // Wrong position
    'capabilities' => [],
],
```

**Right:**
```php
'model' => [
    'class' => Model::class,
    'label' => 'Label',
    'capabilities' => [],
],
```

---

## Verification Checklist

After updating each catalog:

- [ ] All models have labels
- [ ] Labels use Title Case
- [ ] Embeddings models have "(Embeddings)" suffix
- [ ] TTS models have "(TTS)" suffix
- [ ] STT models have "(STT)" suffix
- [ ] No trailing commas issues
- [ ] PHP syntax is valid
- [ ] Array structure is consistent
- [ ] File ends with newline
- [ ] PHP-CS-Fixer passes
- [ ] PHPStan passes

---

## Quick Commands for Testing

```bash
# Test a single file
cd /workspaces/ai
vendor/bin/php-cs-fixer fix src/platform/src/Bridge/OpenAi/ModelCatalog.php
vendor/bin/phpstan analyse src/platform/src/Bridge/OpenAi/

# Test all platform code
vendor/bin/php-cs-fixer fix src/platform/
cd src/platform && vendor/bin/phpstan analyse
vendor/bin/phpunit

# Check specific catalog is loadable
php -r "
require 'vendor/autoload.php';
\$catalog = new Symfony\AI\Platform\Bridge\OpenAi\ModelCatalog();
\$models = \$catalog->getModels();
echo 'Found ' . count(\$models) . ' models\n';
foreach (array_slice(\$models, 0, 3) as \$id => \$model) {
    echo \"  - \$id: label = \" . (\$model['label'] ?? 'MISSING') . \"\n\";
}
"
```

---

## Summary

Total work required:
- **21 catalogs** to update
- **300+ models** to add labels
- **Multiple model types:** Chat (220+), Embeddings (30+), Audio (15+), Video (7+), Image (2+)

Estimated time: **5-9 hours** depending on automation level

**Recommended approach:** Sequential manual updates with batch processing for similar catalogs.

