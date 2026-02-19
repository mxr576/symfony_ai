# Model Catalog Update Execution Plan

## Summary of Updates Required

**Total Catalogs to Update:** 21  
**Total Models to Add Labels:** 300+  
**Dynamic Catalogs (No Updates):** 7

---

## Phase 1: High-Priority Updates (11 catalogs)

These are the most commonly used catalogs with the most models:

### ✓ 1. [OpenAi/ModelCatalog.php](src/platform/src/Bridge/OpenAi/ModelCatalog.php)
- **Models:** 28
- **Types:** Chat (19), Embeddings (3), TTS (2), STT (1), Image (2), Voice (1)
- **Status:** NEEDS LABELS
- **Key Models:** gpt-4o, gpt-5.2, text-embedding-3-large, dall-e-3

### ✓ 2. [Gemini/ModelCatalog.php](src/platform/src/Bridge/Gemini/ModelCatalog.php)
- **Models:** 17
- **Types:** Chat (13), TTS (2), Embeddings (3)
- **Status:** NEEDS LABELS
- **Key Models:** gemini-2.5-pro, gemini-2.5-flash, text-embedding-004

### ✓ 3. [Mistral/ModelCatalog.php](src/platform/src/Bridge/Mistral/ModelCatalog.php)
- **Models:** 16
- **Types:** Chat (15), Embeddings (1)
- **Status:** NEEDS LABELS
- **Key Models:** mistral-large-latest, mistral-medium-latest, mistral-embed

### ✓ 4. [Meta/ModelCatalog.php](src/platform/src/Bridge/Meta/ModelCatalog.php)
- **Models:** 15
- **Types:** Chat (15)
- **Status:** NEEDS LABELS
- **Key Models:** llama-3.3-70B-Instruct, llama-3.1-405b-instruct

### ✓ 5. [Bedrock/ModelCatalog.php](src/platform/src/Bridge/Bedrock/ModelCatalog.php)
- **Models:** 18
- **Types:** Chat (14), Reasoning (4)
- **Status:** NEEDS LABELS
- **Key Models:** nova-premier, claude-opus-4, claude-sonnet-4

### ✓ 6. [Ollama/ModelCatalog.php](src/platform/src/Bridge/Ollama/ModelCatalog.php)
- **Models:** 21
- **Types:** Chat (19), Embeddings (2)
- **Status:** NEEDS LABELS
- **Key Models:** llama3.1, mistral, nomic-embed-text

### ✓ 7. [VertexAi/ModelCatalog.php](src/platform/src/Bridge/VertexAi/ModelCatalog.php)
- **Models:** 9
- **Types:** Chat (6), Embeddings (3)
- **Status:** NEEDS LABELS
- **Key Models:** gemini-2.5-pro, text-embedding-005

### ✓ 8. [Ovh/ModelCatalog.php](src/platform/src/Bridge/Ovh/ModelCatalog.php)
- **Models:** 13
- **Types:** Chat (12), Embeddings (1)
- **Status:** NEEDS LABELS
- **Key Models:** Mistral-Small-3.2-24B-Instruct, Qwen3-Coder-30B

### ✓ 9. [Cerebras/ModelCatalog.php](src/platform/src/Bridge/Cerebras/ModelCatalog.php)
- **Models:** 10
- **Types:** Chat (10)
- **Status:** NEEDS LABELS
- **Key Models:** qwen-3-coder-480b, llama-3.3-70b

### ✓ 10. [ElevenLabs/ModelCatalog.php](src/platform/src/Bridge/ElevenLabs/ModelCatalog.php)
- **Models:** 12
- **Types:** TTS (10), STT (2)
- **Status:** NEEDS LABELS
- **Key Models:** eleven_v3, scribe_v1

---

## Phase 2: Medium-Priority Updates (7 catalogs)

These have fewer models but are still important:

### ✓ 11. [Perplexity/ModelCatalog.php](src/platform/src/Bridge/Perplexity/ModelCatalog.php)
- **Models:** 5
- **Type:** Chat
- **Status:** NEEDS LABELS

### ✓ 12. [Voyage/ModelCatalog.php](src/platform/src/Bridge/Voyage/ModelCatalog.php)
- **Models:** 11
- **Type:** Embeddings
- **Status:** NEEDS LABELS

### ✓ 13. [Albert/ModelCatalog.php](src/platform/src/Bridge/Albert/ModelCatalog.php)
- **Models:** 4
- **Types:** Chat (3), Embeddings (1)
- **Status:** NEEDS LABELS

### ✓ 14. [Cartesia/ModelCatalog.php](src/platform/src/Bridge/Cartesia/ModelCatalog.php)
- **Models:** 2
- **Types:** TTS (1), STT (1)
- **Status:** NEEDS LABELS

### ✓ 15. [DeepSeek/ModelCatalog.php](src/platform/src/Bridge/DeepSeek/ModelCatalog.php)
- **Models:** 2
- **Type:** Chat
- **Status:** NEEDS LABELS

### ✓ 16. [LmStudio/ModelCatalog.php](src/platform/src/Bridge/LmStudio/ModelCatalog.php)
- **Models:** 2
- **Types:** Chat (1), Embeddings (1)
- **Status:** NEEDS LABELS

### ✓ 17. [Decart/ModelCatalog.php](src/platform/src/Bridge/Decart/ModelCatalog.php)
- **Models:** 7
- **Type:** Video
- **Status:** NEEDS LABELS

---

## Phase 3: Moderate-Priority Updates (3 catalogs)

### ✓ 18. [DockerModelRunner/ModelCatalog.php](src/platform/src/Bridge/DockerModelRunner/ModelCatalog.php)
- **Models:** 18+
- **Types:** Chat (15+), Embeddings (3+)
- **Status:** NEEDS LABELS

### ✓ 19. [Replicate/ModelCatalog.php](src/platform/src/Bridge/Replicate/ModelCatalog.php)
- **Models:** 15
- **Type:** Chat
- **Status:** NEEDS LABELS

### ✓ 20. [Scaleway/ModelCatalog.php](src/platform/src/Bridge/Scaleway/ModelCatalog.php)
- **Models:** 12
- **Types:** Chat (11), Embeddings (1)
- **Status:** NEEDS LABELS

---

## Phase 4: Special Cases (2 catalogs)

### ⚠ 21. [Azure/OpenAi/ModelCatalog.php](src/platform/src/Bridge/Azure/OpenAi/ModelCatalog.php)
- **Models:** Inherits all from OpenAi
- **Action:** Uses OpenAi models with class conversion, no separate labels needed
- **Status:** Use OpenAi mappings

### ⚠ 22. [AiMlApi/ModelCatalog.php](src/platform/src/Bridge/AiMlApi/ModelCatalog.php)
- **Models:** 200+ (dynamic from models.dev)
- **Status:** Dynamic - loads from external data
- **Action:** Add labels as models are dynamically registered

---

## Phase 5: Skip These (No Updates Needed)

These catalogs handle models dynamically:

- [ ] [OpenResponses/ModelCatalog.php](src/platform/src/Bridge/OpenResponses/ModelCatalog.php) - Dynamic
- [ ] [ModelsDev/ModelCatalog.php](src/platform/src/Bridge/ModelsDev/ModelCatalog.php) - Dynamic from models.dev
- [ ] [Generic/ModelCatalog.php](src/platform/src/Bridge/Generic/ModelCatalog.php) - Dynamic
- [ ] [OpenRouter/ModelCatalog.php](src/platform/src/Bridge/OpenRouter/ModelCatalog.php) - Dynamic (150+ models)
- [ ] [HuggingFace/ModelCatalog.php](src/platform/src/Bridge/HuggingFace/ModelCatalog.php) - Extends FallbackModelCatalog
- [ ] [FallbackModelCatalog.php](src/platform/src/ModelCatalog/FallbackModelCatalog.php) - Fallback

---

## Implementation Pattern

For each catalog to update, use this pattern:

```php
'model-id' => [
    'class' => ModelClass::class,
    'label' => 'Human Readable Label',  // <-- ADD THIS LINE
    'capabilities' => [
        // ... existing capabilities
    ],
],
```

### Example: OpenAi/ModelCatalog.php

**Before:**
```php
'gpt-4o' => [
    'class' => Gpt::class,
    'capabilities' => [
        Capability::INPUT_MESSAGES,
        // ...
    ],
],
```

**After:**
```php
'gpt-4o' => [
    'class' => Gpt::class,
    'label' => 'GPT 4o',  // <-- NEW
    'capabilities' => [
        Capability::INPUT_MESSAGES,
        // ...
    ],
],
```

---

## Estimated Effort

| Phase | Catalogs | Models | Estimated Time |
|-------|----------|--------|-----------------|
| Phase 1 | 10 | 150 | 2-3 hours |
| Phase 2 | 7 | 45 | 1-2 hours |
| Phase 3 | 3 | 45 | 1-2 hours |
| Phase 4 | 2 | 200+ | 1-2 hours |
| **Total** | **22** | **300+** | **5-9 hours** |

---

## Testing Strategy

After updates:

1. Run PHP-CS-Fixer: `vendor/bin/php-cs-fixer fix src/platform/`
2. Run PHPStan: `cd src/platform && vendor/bin/phpstan analyse`
3. Run tests: `cd src/platform && vendor/bin/phpunit`
4. Verify each catalog can be instantiated and models retrieved with labels

---

## Success Criteria

- [ ] All 21 catalogs have labels defined
- [ ] Labels follow naming conventions
- [ ] No breaking changes to existing functionality
- [ ] PHP-CS-Fixer passes
- [ ] PHPStan passes
- [ ] All tests pass
- [ ] Catalogs are properly documented in CHANGELOG.md

