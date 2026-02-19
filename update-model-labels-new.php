<?php

/**
 * Script to intelligently add 'label' field to all model definitions in catalog files.
 * This script analyzes model IDs and generates human-readable labels based on naming patterns.
 */

declare(strict_types=1);

class ModelLabelGenerator
{
    private int $filesProcessed = 0;
    private int $modelsUpdated = 0;
    private int $filesWithUpdates = 0;
    private array $updateLog = [];

    public function run(): void
    {
        echo "=== Intelligent Model Catalog Label Generator ===\n\n";

        $catalogFiles = $this->findCatalogFiles();

        if (empty($catalogFiles)) {
            echo "No catalog files found!\n";
            return;
        }

        echo "Found " . count($catalogFiles) . " catalog files.\n\n";

        foreach ($catalogFiles as $filePath) {
            $this->processFile($filePath);
        }

        $this->printSummary();
    }

    private function findCatalogFiles(): array
    {
        $files = [];
        $bridgeDir = __DIR__ . '/src/platform/src/Bridge';

        if (!is_dir($bridgeDir)) {
            echo "Error: Bridge directory not found at $bridgeDir\n";
            return [];
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($bridgeDir),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($iterator as $file) {
            if (preg_match('/(ModelCatalog|ApiCatalog)\.php$/', $file->getFilename())) {
                $files[] = $file->getRealPath();
            }
        }

        // Also check FallbackModelCatalog
        $fallbackFile = __DIR__ . '/src/platform/src/ModelCatalog/FallbackModelCatalog.php';
        if (file_exists($fallbackFile)) {
            $files[] = $fallbackFile;
        }

        return $files;
    }

    private function processFile(string $filePath): void
    {
        ++$this->filesProcessed;
        
        $originalContent = file_get_contents($filePath);
        $updatedContent = $originalContent;

        // Find all model definitions and update those without labels
        $updatedContent = $this->updateLabelsInContent($updatedContent, $filePath);

        if ($originalContent !== $updatedContent) {
            ++$this->filesWithUpdates;
            file_put_contents($filePath, $updatedContent);
            $relPath = str_replace(__DIR__ . '/', '', $filePath);
            echo "✓ Updated: " . $relPath . "\n";
        }
    }

    private function updateLabelsInContent(string $content, string $filePath): string
    {
        // Match model entries: 'model-id' => [ 'class' => ClassName::class, 'capabilities' => [...]
        // We want to add 'label' right after the class line if it doesn't exist
        
        $pattern = '/\'([^\']+)\'\s*=>\s*\[\s*\n(\s+)\'class\'\s*=>\s*([^,]+),/';
        
        $content = preg_replace_callback(
            $pattern,
            function (array $matches) use ($filePath): string {
                $modelId = $matches[1];
                $indent = $matches[2];
                $classValue = $matches[3];

                // Check if a label already exists in this entry
                // Look ahead to see if there's a 'label' key
                $checkPattern = '/\'class\'\s*=>\s*[^,]+,\s*\'label\'/';
                if (preg_match($checkPattern, $matches[0])) {
                    // Label already exists, skip
                    return $matches[0];
                }

                // Generate label intelligently from model ID
                $label = $this->generateLabel($modelId);
                ++$this->modelsUpdated;

                $this->updateLog[] = "  - $modelId -> '$label' (" . basename($filePath) . ')';

                // Return the match with label injected after class
                return "'" . $modelId . "' => [\n" . $indent . "'class' => " . trim($classValue) . ",\n" . 
                       $indent . "'label' => '" . $label . "',";
            },
            $content
        );

        return $content;
    }

    private function generateLabel(string $modelId): string
    {
        // Remove date suffixes (e.g., 20250219)
        $label = preg_replace('/-\d{8}$/', '', $modelId);
        
        // Special handling for specific model families ===
        
        // Llama models: llama-3.1-70b -> Llama 3.1 70B
        if (preg_match('/^llama-(\d+(?:\.\d+)?)-(\d+)b/i', $label, $matches)) {
            $version = $matches[1];
            $size = $matches[2];
            return "Llama " . $version . " " . $size . "B";
        }
        
        // Mistral models: mistral-7b, mistral-small-24b
        if (preg_match('/^mistral-(?:large|medium|small|nemo)?-?(\d+)b?/i', $label, $matches)) {
            if (preg_match('/^mistral-(large|medium|small|nemo)/i', $label, $nameMatch)) {
                $name = ucfirst(strtolower($nameMatch[1]));
                if (preg_match('/(\d+)b/i', $label, $sizeMatch)) {
                    return "Mistral " . $name . " " . $sizeMatch[1] . "B";
                }
                return "Mistral " . $name;
            }
            if (preg_match('/(\d+)b/i', $label, $sizeMatch)) {
                return "Mistral " . $sizeMatch[1] . "B";
            }
        }
        
        // GPT models: gpt-4, gpt-4o, gpt-3.5-turbo
        if (preg_match('/^gpt-([0-9.]+[a-z]?)(?:-(.*))?/', $label, $matches)) {
            $version = $matches[1];
            $suffix = isset($matches[2]) ? $matches[2] : '';
            
            if ('' === $suffix) {
                return "GPT-" . strtoupper($version);
            }
            
            // Remove date suffixes from suffix
            $suffix = preg_replace('/-\d{8}.*$/', '', $suffix);
            $suffix = trim($suffix);
            
            if ('' === $suffix) {
                return "GPT-" . strtoupper($version);
            }
            
            // Format: gpt-4-turbo -> GPT-4 Turbo
            $suffix = ucwords(str_replace('-', ' ', $suffix));
            return "GPT-" . strtoupper($version) . " " . $suffix;
        }
        
        // Claude models: claude-3-opus, claude-3.5-sonnet
        if (preg_match('/^claude-(\d+(?:\.\d+)?)-(.+?)(?:-\d{8})?$/', $label, $matches)) {
            $version = $matches[1];
            $name = $matches[2];
            $name = ucfirst(strtolower($name));
            return "Claude " . $version . " " . $name;
        }
        
        // Embedding models
        if (preg_match('/embed|embedding/i', $label)) {
            $base = preg_replace('/([-_]?embed(?:ding)?[-_]?text)?[-_]?.*/i', '', $label);
            $base = trim($base);
            if ('' === $base) {
                $base = preg_replace('/[-_]embed.*/i', '', $label);
            }
            $formatted = $this->formatWords($base);
            return $formatted . " (Embeddings)";
        }
        
        // TTS models
        if (preg_match('/\btts\b|text-to-speech|tts-1/i', $label)) {
            $base = preg_replace('/([-_]?tts(?:-\w+)?[-_]?text-to-speech[-_]?)?[-_]?.*/i', '', $label);
            $base = trim($base);
            if ('' !== $base && 'tts' !== strtolower($base)) {
                $formatted = $this->formatWords($base);
                return $formatted . " (TTS)";
            }
            return "TTS (TTS)";
        }
        
        // STT models (Speech-to-text, Whisper)
        if (preg_match('/\bstt\b|speech-to-text|whisper/i', $label)) {
            if (preg_match('/whisper/i', $label)) {
                return "Whisper (STT)";
            }
            $base = preg_replace('/([-_]?stt(?:-\w+)?[-_]?speech-to-text[-_]?)?[-_]?.*/i', '', $label);
            $base = trim($base);
            if ('' !== $base && 'stt' !== strtolower($base)) {
                $formatted = $this->formatWords($base);
                return $formatted . " (STT)";
            }
            return "Speech to Text (STT)";
        }
        
        // Image generation models
        if (preg_match('/dall-?e|image.*generat/i', $label)) {
            if (preg_match('/dall-?e-(\d+)/i', $label, $matches)) {
                return "DALL-E " . $matches[1];
            }
            if (preg_match('/text.*image|image.*generat/i', $label)) {
                $base = preg_replace('/[-_](text-)?to[-_](image|picture).*$/i', '', $label);
                $formatted = $this->formatWords($base);
                return $formatted . " (Image Generation)";
            }
        }
        
        // Video generation models
        if (preg_match('/video.*generat|text.*video/i', $label)) {
            $base = preg_replace('/[-_](text-)?to[-_]video.*$/i', '', $label);
            $formatted = $this->formatWords($base);
            return $formatted . " (Video Generation)";
        }
        
        // Default: just format the model ID nicely
        return $this->formatWords($label);
    }

    private function formatWords(string $text): string
    {
        // Replace hyphens and underscores with spaces
        $formatted = preg_replace('/[-_]/', ' ', $text);
        
        // Split and process words
        $words = explode(' ', $formatted);
        $formatted_words = [];

        foreach ($words as $word) {
            if ('' === $word) {
                continue;
            }

            // Handle numbers like "3b", "70b", "7b"
            if (preg_match('/^(\d+)b$/i', $word)) {
                $formatted_words[] = strtoupper($word);
            }
            // Handle version numbers and decimal numbers like "3.1", "2.5"
            elseif (preg_match('/^\d+(\.\d+)?$/', $word)) {
                $formatted_words[] = $word;
            }
            // Handle other numbers
            elseif (preg_match('/^\d+/', $word)) {
                $formatted_words[] = $word;
            }
            // Handle acronyms
            elseif (preg_match('/^[a-z]{1,3}$/i', $word) && strlen($word) <= 3) {
                $formatted_words[] = strtoupper($word);
            }
            // Normal word - capitalize first letter
            else {
                $formatted_words[] = ucfirst(strtolower($word));
            }
        }

        return implode(' ', array_filter($formatted_words, function ($w) {
            return '' !== $w;
        }));
    }

    private function printSummary(): void
    {
        echo "\n=== Summary ===\n";
        echo "Files processed: " . $this->filesProcessed . "\n";
        echo "Files with updates: " . $this->filesWithUpdates . "\n";
        echo "Models updated: " . $this->modelsUpdated . "\n";
        
        if (!empty($this->updateLog)) {
            echo "\nUpdated models:\n";
            foreach (array_slice($this->updateLog, 0, 50) as $log) {
                echo $log . "\n";
            }
            if (count($this->updateLog) > 50) {
                echo "  ... and " . (count($this->updateLog) - 50) . " more\n";
            }
        }
        
        echo "\nDone!\n";
    }
}

$updater = new ModelLabelGenerator();
$updater->run();
