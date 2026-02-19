<?php

/**
 * Automated script to add 'label' field to model catalog entries
 * This script processes all catalog files in the Platform bridge
 */

class ModelLabelUpdater {
    private array $modelLabels = [];
    private int $filesUpdated = 0;
    private int $modelsUpdated = 0;

    public function __construct() {
        $this->initializeLabels();
    }

    private function initializeLabels(): void {
        // Comprehensive label mapping
        $this->modelLabels = [
            // OpenAI models
            'gpt-3.5-turbo' => 'GPT-3.5 Turbo',
            'gpt-3.5-turbo-instruct' => 'GPT-3.5 Turbo Instruct',
            'gpt-4' => 'GPT-4',
            'gpt-4-turbo' => 'GPT-4 Turbo',
            'gpt-4o' => 'GPT-4o',
            'gpt-4o-mini' => 'GPT-4o Mini',
            'gpt-4o-audio-preview' => 'GPT-4o Audio',
            'o3' => 'O3',
            'o3-mini' => 'O3 Mini',
            'o3-mini-high' => 'O3 Mini High',
            'gpt-4.5-preview' => 'GPT-4.5 Preview',
            'gpt-4.1' => 'GPT-4.1',
            'gpt-4.1-mini' => 'GPT-4.1 Mini',
            'gpt-4.1-nano' => 'GPT-4.1 Nano',
            'gpt-5' => 'GPT-5',
            'gpt-5-chat-latest' => 'GPT-5 Chat',
            'gpt-5-mini' => 'GPT-5 Mini',
            'gpt-5-nano' => 'GPT-5 Nano',
            'gpt-5.2' => 'GPT-5.2',
            'text-embedding-ada-002' => 'Text Embedding Ada 002 (Embeddings)',
            'text-embedding-3-large' => 'Text Embedding 3 Large (Embeddings)',
            'text-embedding-3-small' => 'Text Embedding 3 Small (Embeddings)',
            'tts-1' => 'TTS-1 (TTS)',
            'tts-1-hd' => 'TTS-1 HD (TTS)',
            'gpt-4o-mini-tts' => 'GPT-4o Mini (TTS)',
            'whisper-1' => 'Whisper (STT)',
            'dall-e-2' => 'DALL-E 2',
            'dall-e-3' => 'DALL-E 3',

            // Gemini models
            'gemini-3-flash-preview' => 'Gemini 3 Flash',
            'gemini-3-pro-preview' => 'Gemini 3 Pro',
            'gemini-3-pro-image-preview' => 'Gemini 3 Pro Vision',
            'gemini-2.5-flash' => 'Gemini 2.5 Flash',
            'gemini-2.5-pro' => 'Gemini 2.5 Pro',
            'gemini-2.5-flash-lite' => 'Gemini 2.5 Flash Lite',
            'gemini-2.0-flash' => 'Gemini 2.0 Flash',
            'gemini-2.0-pro-exp-02-05' => 'Gemini 2.0 Pro',
            'gemini-2.0-flash-lite-preview-02-05' => 'Gemini 2.0 Flash Lite',
            'gemini-2.0-flash-thinking-exp-01-21' => 'Gemini 2.0 Flash Thinking',
            'gemini-1.5-flash' => 'Gemini 1.5 Flash',
            'gemini-1.5-pro' => 'Gemini 1.5 Pro',
            'gemini-1.5-flash-8b' => 'Gemini 1.5 Flash 8B',
            'gemini-embedding-001' => 'Gemini Embedding (Embeddings)',
            'gemini-embedding-exp-03-07' => 'Gemini Embedding (Embeddings)',
            'text-embedding-004' => 'Text Embedding 004 (Embeddings)',
            'embedding-001' => 'Embedding 001 (Embeddings)',
            'text-embedding-005' => 'Text Embedding 005 (Embeddings)',
            'text-multilingual-embedding-002' => 'Multilingual Embedding 002 (Embeddings)',

            // Mistral models
            'codestral-latest' => 'Codestral',
            'devstral-medium-latest' => 'Devstral Medium',
            'devstral-small-latest' => 'Devstral Small',
            'mistral-large-latest' => 'Mistral Large',
            'mistral-medium-latest' => 'Mistral Medium',
            'mistral-small-latest' => 'Mistral Small',
            'open-mistral-nemo' => 'Open Mistral Nemo',
            'mistral-saba-latest' => 'Mistral Saba',
            'ministral-3b-latest' => 'Ministral 3B',
            'ministral-8b-latest' => 'Ministral 8B',
            'ministral-14b-latest' => 'Ministral 14B',
            'pixstral-large-latest' => 'Pixstral Large',
            'pixstral-12b-latest' => 'Pixstral 12B',
            'voxtral-small-latest' => 'Voxtral Small',
            'voxtral-mini-latest' => 'Voxtral Mini',
            'mistral-embed' => 'Mistral Embed (Embeddings)',

            // Meta Llama models
            'llama-3.3-70B-Instruct' => 'Llama 3.3 70B Instruct',
            'llama-3.2-90b-vision-instruct' => 'Llama 3.2 90B Vision Instruct',
            'llama-3.2-11b-vision-instruct' => 'Llama 3.2 11B Vision Instruct',
            'llama-3.2-3b' => 'Llama 3.2 3B',
            'llama-3.2-3b-instruct' => 'Llama 3.2 3B Instruct',
            'llama-3.2-1b' => 'Llama 3.2 1B',
            'llama-3.2-1b-instruct' => 'Llama 3.2 1B Instruct',
            'llama-3.1-405b-instruct' => 'Llama 3.1 405B Instruct',
            'llama-3.1-70b' => 'Llama 3.1 70B',
            'llama-3-70b-instruct' => 'Llama 3 70B Instruct',
            'llama-3.1-8b' => 'Llama 3.1 8B',
            'llama-3.1-8b-instruct' => 'Llama 3.1 8B Instruct',
            'llama-3-70b' => 'Llama 3 70B',
            'llama-3-8b-instruct' => 'Llama 3 8B Instruct',
            'llama-3-8b' => 'Llama 3 8B',
            'llama3.1-8b' => 'Llama 3.1 8B',
            'llama-4-scout-17b-16e-instruct' => 'Llama 4 Scout 17B',
            'llama-4-maverick-17b-128e-instruct' => 'Llama 4 Maverick 17B',

            // Voyage models
            'voyage-3.5' => 'Voyage 3.5 (Embeddings)',
            'voyage-3.5-lite' => 'Voyage 3.5 Lite (Embeddings)',
            'voyage-3' => 'Voyage 3 (Embeddings)',
            'voyage-3-lite' => 'Voyage 3 Lite (Embeddings)',
            'voyage-3-large' => 'Voyage 3 Large (Embeddings)',
            'voyage-finance-2' => 'Voyage Finance 2 (Embeddings)',
            'voyage-multilingual-2' => 'Voyage Multilingual 2 (Embeddings)',
            'voyage-law-2' => 'Voyage Law 2 (Embeddings)',
            'voyage-code-3' => 'Voyage Code 3 (Embeddings)',
            'voyage-code-2' => 'Voyage Code 2 (Embeddings)',
            'voyage-multimodal-3' => 'Voyage Multimodal 3 (Embeddings)',

            // Perplexity models
            'sonar' => 'Sonar',
            'sonar-pro' => 'Sonar Pro',
            'sonar-reasoning' => 'Sonar Reasoning',
            'sonar-reasoning-pro' => 'Sonar Reasoning Pro',
            'sonar-deep-research' => 'Sonar Deep Research',

            // VertexAI models
            'gemini-3-pro-preview' => 'Gemini 3 Pro',
            'gemini-2.5-pro' => 'Gemini 2.5 Pro',
            'gemini-2.5-flash' => 'Gemini 2.5 Flash',
            'gemini-2.0-flash' => 'Gemini 2.0 Flash',
            'gemini-2.5-flash-lite' => 'Gemini 2.5 Flash Lite',
            'gemini-2.0-flash-lite' => 'Gemini 2.0 Flash Lite',

            // Others
            'openweight-small' => 'Albert Small',
            'openweight-medium' => 'Albert Medium',
            'openweight-large' => 'Albert Large',
            'openweight-embeddings' => 'Albert Embeddings (Embeddings)',
            'sonic-3' => 'Sonic 3 (TTS)',
            'ink-whisper' => 'Ink Whisper (STT)',
            'qwen-3-32b' => 'Qwen 3 32B',
            'qwen-3-235b-a22b-instruct-2507' => 'Qwen 3 235B Instruct',
            'qwen-3-235b-a22b-thinking-2507' => 'Qwen 3 235B Thinking',
            'qwen-3-coder-480b' => 'Qwen 3 Coder 480B',
            'gpt-oss-120b' => 'GPT Open Source 120B',
            'gpt-oss-20b' => 'GPT Open Source 20B',
            'zai-glm-4.7' => 'Zai GLM 4.7',
            'deepseek-chat' => 'DeepSeek Chat',
            'deepseek-reasoner' => 'DeepSeek Reasoner',
            'deepseek-r1' => 'DeepSeek R1',
            'deepseek-r1-distill-llama-70b' => 'DeepSeek R1 Distill Llama 70B',
            'nova-micro' => 'Nova Micro',
            'nova-lite' => 'Nova Lite',
            'nova-pro' => 'Nova Pro',
            'nova-premier' => 'Nova Premier',
            'claude-3-haiku-20240307' => 'Claude 3 Haiku',
            'claude-3-opus-20240229' => 'Claude 3 Opus',
            'claude-3-5-haiku-latest' => 'Claude 3.5 Haiku',
            'claude-3-5-haiku-20241022' => 'Claude 3.5 Haiku',
            'claude-3-7-sonnet-latest' => 'Claude 3.7 Sonnet',
            'claude-3-7-sonnet-20250219' => 'Claude 3.7 Sonnet',
            'claude-sonnet-4-20250514' => 'Claude Sonnet 4',
            'claude-sonnet-4-0' => 'Claude Sonnet 4',
            'claude-opus-4-20250514' => 'Claude Opus 4',
            'claude-opus-4-0' => 'Claude Opus 4',
            'claude-opus-4-1' => 'Claude Opus 4.1',
            'claude-opus-4-1-20250805' => 'Claude Opus 4.1',
            'claude-sonnet-4-5-20250929' => 'Claude Sonnet 4.5',
            'claude-haiku-4-5-20251001' => 'Claude Haiku 4.5',
            'claude-3-sonnet-20240229' => 'Claude 3 Sonnet',
        ];
    }

    private function getLabel(string $modelId): string {
        if (isset($this->modelLabels[$modelId])) {
            return $this->modelLabels[$modelId];
        }

        // Fallback: generate from model ID
        return ucwords(str_replace(['-', '_', '.'], ' ', $modelId));
    }

    public function processFile(string $filePath): bool {
        if (!file_exists($filePath)) {
            return false;
        }

        $content = file_get_contents($filePath);
        $originalContent = $content;

        // Find all model entries: 'model-id' => [ 'class' => ...
        // We need to insert 'label' after the 'class' line if it doesn't exist
        
        $pattern = "/(\\s+)'([^']+)'\\s*=>\\s*\\[\s*'class'\\s*=>\\s*([^,]+),\\s*(?!'label')/";

        $content = preg_replace_callback($pattern, function ($matches) {
            $indent = $matches[1];
            $modelId = $matches[2];
            $class = $matches[3];
            $label = $this->getLabel($modelId);

            ++$this->modelsUpdated;

            return "{$indent}'{$modelId}' => [\n{$indent}    'class' => {$class},\n{$indent}    'label' => '{$label}',";
        }, $content);

        if ($content !== $originalContent) {
            file_put_contents($filePath, $content);
            ++$this->filesUpdated;
            return true;
        }

        return false;
    }

    public function processDirectory(string $dir): void {
        $iterator = new RecursiveDirectoryIterator($dir);
        $filter = new RecursiveCallbackFilterIterator($iterator, function ($fileInfo) {
            return $fileInfo->getBasename() !== '.' && $fileInfo->getBasename() !== '..';
        });
        $recursiveIterator = new RecursiveIteratorIterator($filter);
        $regexFilter = new RegexIterator($recursiveIterator, '/(?:ModelCatalog|ApiCatalog)\\.php$/');

        $count = 0;
        foreach ($regexFilter as $file) {
            if ($this->processFile($file->getPathname())) {
                echo "✓ Updated: " . str_replace('/workspaces/ai/', '', $file->getPathname()) . "\n";
            } else {
                echo "- Skipped: " . str_replace('/workspaces/ai/', '', $file->getPathname()) . "\n";
            }
            ++$count;
        }

        // Also process FallbackModelCatalog files
        $fallbackFiles = [
            '/workspaces/ai/src/platform/src/ModelCatalog/FallbackModelCatalog.php',
            '/workspaces/ai/src/platform/src/Bridge/OpenResponses/FallbackModelCatalog.php',
        ];

        foreach ($fallbackFiles as $file) {
            if (file_exists($file)) {
                if ($this->processFile($file)) {
                    echo "✓ Updated: " . str_replace('/workspaces/ai/', '', $file) . "\n";
                } else {
                    echo "- Skipped: " . str_replace('/workspaces/ai/', '', $file) . "\n";
                }
                ++$count;
            }
        }

        echo "\n========================================\n";
        echo "Summary:\n";
        echo "- Files processed: {$count}\n";
        echo "- Files updated: {$this->filesUpdated}\n";
        echo "- Models updated: {$this->modelsUpdated}\n";
        echo "========================================\n";
    }
}

$updater = new ModelLabelUpdater();
$updater->processDirectory('/workspaces/ai/src/platform/src/Bridge');
