<?php

/**
 * Script to intelligently add 'label' field to all model definitions in catalog files.
 * This script analyzes model IDs and generates human-readable labels based on naming patterns.
 */

declare(strict_types=1);
    'gemini-2.0-pro-exp-02-05' => 'Gemini 2 Pro Experimental',
    'gemini-2.0-flash-lite-preview-02-05' => 'Gemini 2 Flash Lite Preview',
    'gemini-2.0-flash-thinking-exp-01-21' => 'Gemini 2 Flash Thinking',
    'gemini-1.5-flash' => 'Gemini 1.5 Flash',
    'gemini-1.5-pro' => 'Gemini 1.5 Pro',
    'gemini-1.5-flash-8b' => 'Gemini 1.5 Flash 8B',
    'gemini-exp-1114' => 'Gemini Experimental 1114',
    'gemini-exp-1121' => 'Gemini Experimental 1121',
    'gemini-embedding-001' => 'Gemini Embedding (Embeddings)',
    'text-embedding-005' => 'Text Embedding 005 (Embeddings)',
    'text-multilingual-embedding-002' => 'Multilingual Embedding 002 (Embeddings)',

    // Mistral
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

    // Meta Llama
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

    // Voyage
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

    // Perplexity
    'sonar' => 'Sonar',
    'sonar-pro' => 'Sonar Pro',
    'sonar-reasoning' => 'Sonar Reasoning',
    'sonar-reasoning-pro' => 'Sonar Reasoning Pro',
    'sonar-deep-research' => 'Sonar Deep Research',

    // VertexAI
    'gemini-3-pro-preview' => 'Gemini 3 Pro Preview',
    'gemini-2.5-pro' => 'Gemini 2.5 Pro',
    'gemini-2.5-flash' => 'Gemini 2.5 Flash',
    'gemini-2.0-flash' => 'Gemini 2 Flash',
    'gemini-2.5-flash-lite' => 'Gemini 2.5 Flash Lite',
    'gemini-2.0-flash-lite' => 'Gemini 2 Flash Lite',
    'gemini-embedding-001' => 'Gemini Embedding (Embeddings)',
    'text-embedding-005' => 'Text Embedding 005 (Embeddings)',
    'text-multilingual-embedding-002' => 'Multilingual Embedding 002 (Embeddings)',

    // Albert
    'openweight-small' => 'Albert Small',
    'openweight-medium' => 'Albert Medium',
    'openweight-large' => 'Albert Large',
    'openweight-embeddings' => 'Albert Embeddings (Embeddings)',

    // Cartesia
    'sonic-3' => 'Sonic 3 (TTS)',
    'ink-whisper' => 'Ink Whisper (STT)',

    // Cerebras
    'llama-4-scout-17b-16e-instruct' => 'Llama 4 Scout 17B Instruct',
    'llama3.1-8b' => 'Llama 3.1 8B',
    'llama-3.3-70b' => 'Llama 3.3 70B',
    'llama-4-maverick-17b-128e-instruct' => 'Llama 4 Maverick 17B Instruct',
    'qwen-3-32b' => 'Qwen 3 32B',
    'qwen-3-235b-a22b-instruct-2507' => 'Qwen 3 235B Instruct',
    'qwen-3-235b-a22b-thinking-2507' => 'Qwen 3 235B Thinking',
    'qwen-3-coder-480b' => 'Qwen 3 Coder 480B',
    'gpt-oss-120b' => 'GPT Open Source 120B',
    'zai-glm-4.7' => 'Zai GLM 4.7',

    // DeepSeek
    'deepseek-chat' => 'DeepSeek Chat',
    'deepseek-reasoner' => 'DeepSeek Reasoner',

    // Bedrock
    'nova-micro' => 'Nova Micro',
    'nova-lite' => 'Nova Lite',
    'nova-pro' => 'Nova Pro',
    'nova-premier' => 'Nova Premier',
    'claude-3-7-sonnet-20250219' => 'Claude 3.7 Sonnet',
    'claude-3-haiku-20240307' => 'Claude 3 Haiku',
    'claude-3-5-haiku-latest' => 'Claude 3.5 Haiku',
    'claude-3-sonnet-20240229' => 'Claude 3 Sonnet',

    // ElevenLabs
    'eleven_v3' => 'Eleven V3 (TTS)',
    'eleven_ttv_v3' => 'Eleven TTV V3 (TTS)',
    'eleven_multilingual_v2' => 'Eleven Multilingual V2 (TTS)',
    'eleven_flash_v2_5' => 'Eleven Flash V2.5 (TTS)',
    'eleven_flashv2' => 'Eleven Flash V2 (TTS)',
    'eleven_turbo_v2_5' => 'Eleven Turbo V2.5 (TTS)',
    'eleven_turbo_v2' => 'Eleven Turbo V2 (TTS)',
    'eleven_multilingual_sts_v2' => 'Eleven Multilingual STS V2 (TTS)',
    'eleven_multilingual_ttv_v2' => 'Eleven Multilingual TTV V2 (TTS)',
    'eleven_english_sts_v2' => 'Eleven English STS V2 (TTS)',
    'scribe_v1' => 'Scribe V1',
    'scribe_v1_experimental' => 'Scribe V1 Experimental',

    // Ollama
    'deepseek-r1' => 'DeepSeek R1',
    'gpt-oss' => 'GPT Open Source',
    'llama3.1' => 'Llama 3.1',
    'llama3.2' => 'Llama 3.2',
    'llama3' => 'Llama 3',
    'mistral' => 'Mistral',
    'qwen3' => 'Qwen 3',
    'qwen' => 'Qwen',
    'qwen2' => 'Qwen 2',
    'qwen2.5' => 'Qwen 2.5',
    'qwen2.5-coder' => 'Qwen 2.5 Coder',
    'gemma3n' => 'Gemma 3 Nano',
    'gemma3' => 'Gemma 3',
    'qwen2.5vl' => 'Qwen 2.5 Vision',
    'llava' => 'LLaVA',
    'phi3' => 'Phi 3',
    'gemma2' => 'Gemma 2',
    'gemma' => 'Gemma',
    'llama2' => 'Llama 2',
    'nomic-embed-text' => 'Nomic Embed Text (Embeddings)',
    'bge-m3' => 'BGE M3 (Embeddings)',
    'all-minilm' => 'All MiniLM (Embeddings)',

    // DockerModelRunner
    'ai/gemma3n' => 'Gemma 3 Nano',
    'ai/gemma3' => 'Gemma 3',
    'ai/qwen2.5' => 'Qwen 2.5',
    'ai/qwen3' => 'Qwen 3',
    'ai/qwen3-coder' => 'Qwen 3 Coder',
    'ai/llama3.1' => 'Llama 3.1',
    'ai/llama3.2' => 'Llama 3.2',
    'ai/llama3.3' => 'Llama 3.3',
    'ai/mistral' => 'Mistral',
    'ai/mistral-nemo' => 'Mistral Nemo',
    'ai/phi4' => 'Phi 4',
    'ai/deepseek-r1-distill-llama' => 'DeepSeek R1 Distill Llama',
    'ai/seed-oss' => 'Seed OSS',
    'ai/gpt-oss' => 'GPT Open Source',
    'ai/smollm2' => 'SmolLM 2',
    'ai/smollm3' => 'SmolLM 3',
    'ai/nomic-embed-text-v1.5' => 'Nomic Embed Text 1.5 (Embeddings)',
    'ai/mxbai-embed-large' => 'MXBAI Embed Large (Embeddings)',
    'ai/embeddinggemma' => 'Embedding Gemma (Embeddings)',
    'ai/granite-embedding-multilingual' => 'Granite Embedding Multilingual (Embeddings)',

    // LmStudio
    'gemma-3-4b-it-qat' => 'Gemma 3 4B IT',
    'text-embedding-nomic-embed-text-v2-moe' => 'Nomic Embed Text V2 MOE (Embeddings)',

    // Decart
    'lucy-dev-i2v' => 'Lucy Dev Image to Video',
    'lucy-pro-t2i' => 'Lucy Pro Text to Image',
    'lucy-pro-t2v' => 'Lucy Pro Text to Video',
    'lucy-pro-i2i' => 'Lucy Pro Image to Image',
    'lucy-pro-i2v' => 'Lucy Pro Image to Video',
    'lucy-pro-v2v' => 'Lucy Pro Video to Video',
    'lucy-pro-flf2v' => 'Lucy Pro Frame to Video',

    // Replicate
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

    // Scaleway
    'deepseek-r1-distill-llama-70b' => 'DeepSeek R1 Distill Llama 70B',
    'gemma-3-27b-it' => 'Gemma 3 27B IT',
    'llama-3.1-8b-instruct' => 'Llama 3.1 8B Instruct',
    'llama-3.3-70b-instruct' => 'Llama 3.3 70B Instruct',
    'devstral-small-2505' => 'Devstral Small',
    'mistral-nemo-instruct-2407' => 'Mistral Nemo Instruct',
    'pixtral-12b-2409' => 'Pixtral 12B',
    'mistral-small-3.2-24b-instruct-2506' => 'Mistral Small 24B Instruct',
    'gpt-oss-120b' => 'GPT Open Source 120B',
    'qwen3-coder-30b-a3b-instruct' => 'Qwen 3 Coder 30B Instruct',
    'qwen3-235b-a22b-instruct-2507' => 'Qwen 3 235B Instruct',
    'bge-multilingual-gemma2' => 'BGE Multilingual Gemma 2 (Embeddings)',

    // Ovh
    'Qwen3Guard-Gen-8B' => 'Qwen 3 Guard Gen 8B',
    'Qwen3Guard-Gen-0.6B' => 'Qwen 3 Guard Gen 0.6B',
    'Qwen3-Coder-30B-A3B-Instruct' => 'Qwen 3 Coder 30B Instruct',
    'gpt-oss-20b' => 'GPT Open Source 20B',
    'gpt-oss-120b' => 'GPT Open Source 120B',
    'Qwen3-32B' => 'Qwen 3 32B',
    'Mistral-Small-3.2-24B-Instruct-2506' => 'Mistral Small 24B Instruct',
    'Qwen2.5-VL-72B-Instruct' => 'Qwen 2.5 Vision 72B Instruct',
    'Llama-3.1-8B-Instruct' => 'Llama 3.1 8B Instruct',
    'Mistral-7B-Instruct-v0.3' => 'Mistral 7B Instruct',
    'Meta-Llama-3_3-70B-Instruct' => 'Llama 3.3 70B Instruct',
    'Mistral-Nemo-Instruct-2407' => 'Mistral Nemo Instruct',
    'bge-multilingual-gemma2' => 'BGE Multilingual Gemma 2 (Embeddings)',
    'bge-m3' => 'BGE M3 (Embeddings)',
];

function generateLabel(string $modelId): string {
    global $labelMappings;
    return $labelMappings[$modelId] ?? ucwords(str_replace(['-', '_'], ' ', $modelId));
}

function processFile(string $filePath): void {
    if (!file_exists($filePath)) {
        echo "❌ File not found: $filePath\n";
        return;
    }

    $content = file_get_contents($filePath);
    $originalContent = $content;

    // Parse the file to find model entries
    $pattern = '/\'([^\']++)\'\s*+=>\s*\[\s*\'class\'\s*+=>\s*(?:[^,]++),?\s*\'capabilities\'/';
    $hasChanges = false;

    if (preg_match_all($pattern, $content, $matches, PREG_OFFSET_CAPTURE)) {
        // Process matches in reverse to maintain offsets
        $matchCount = count($matches[0]);
        for ($i = $matchCount - 1; $i >= 0; --$i) {
            $modelId = $matches[1][$i][0];
            $offset = $matches[0][$i][1];
            
            // Check if label already exists
            $checkPattern = '/\'class\'\s*+=>\s*(?:[^,]++),?\s*\'label\'/';
            $segment = substr($content, max(0, $offset - 50), 300);
            
            if (!preg_match($checkPattern, $segment)) {
                // Find the exact position to insert the label
                $classPattern = '/\'class\'\s*+=>\s*([^,]++),?/';
                if (preg_match($classPattern, $segment, $classMatches)) {
                    $classEnd = $offset - 50 + strpos($segment, $classMatches[0]) + strlen($classMatches[0]);
                    $label = generateLabel($modelId);
                    $insertText = "\n                'label' => '{$label}',";
                    $content = substr_replace($content, $insertText, $classEnd, 0);
                    $hasChanges = true;
                }
            }
        }
    }

    if ($hasChanges) {
        file_put_contents($filePath, $content);
        echo "✅ Updated: $filePath\n";
    } else {
        echo "⏭️  Skipped (no changes needed): $filePath\n";
    }
}

// Get all catalog files
$baseDir = '/workspaces/ai/src/platform/src/Bridge';
$files = [];

$iterator = new RecursiveDirectoryIterator($baseDir);
$recursiveIterator = new RecursiveIteratorIterator($iterator);
$regexIterator = new RegexIterator($recursiveIterator, '/(ModelCatalog|ApiCatalog)\.php$/');

foreach ($regexIterator as $file) {
    $files[] = $file->getPathname();
}

// Also check FallbackModelCatalog
$fallbackFile = '/workspaces/ai/src/platform/src/ModelCatalog/FallbackModelCatalog.php';
if (file_exists($fallbackFile)) {
    $files[] = $fallbackFile;
}

echo "Found " . count($files) . " catalog files\n\n";

foreach ($files as $file) {
    processFile($file);
}

echo "\n✨ Done!\n";
