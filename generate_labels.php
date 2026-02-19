<?php

// Helper function to convert model ID to human-readable label
function generateLabel(string $modelId): string {
    // Remove :free, :exacto modifiers
    $clean = preg_replace('/:(free|exacto)$/', '', $modelId);
    
    // Split by / to get provider and model part
    $parts = explode('/', $clean);
    if (count($parts) === 2) {
        $provider = $parts[0];
        $model = $parts[1];
    } else {
        $model = $clean;
    }
    
    // Handle special cases
    $replacements = [
        'gpt-' => 'GPT ',
        'gemini-' => 'Gemini ',
        'claude-' => 'Claude ',
        'llama-' => 'Llama ',
        'mistral-' => 'Mistral ',
        'deepseek-' => 'DeepSeek ',
        'qwen' => 'Qwen',
        'grok-' => 'Grok ',
        'qwq-' => 'QwQ ',
        'cogito-' => 'Cogito ',
    ];
    
    foreach ($replacements as $search => $replace) {
        $model = str_ireplace($search, $replace, $model);
    }
    
    // Convert hyphens and underscores to spaces
    $model = str_replace(['-', '_'], ' ', $model);
    
    // Capitalize words
    $model = ucwords(strtolower($model));
    
    // Clean up extra spaces
    $model = preg_replace('/\s+/', ' ', $model);
    $model = trim($model);
    
    return $model;
}

// Read the file
$filePath = '/workspaces/ai/src/platform/src/Bridge/OpenRouter/ModelCatalog.php';
$content = file_get_contents($filePath);

// Extract all model IDs using regex
preg_match_all("/\n\s+'([^']+)'\s+=>\s+\[\n\s+'class'\s+=>\s+(CompletionsModel|EmbeddingsModel)::class,/", $content, $matches);

$models = $matches[1];
$classes = $matches[2];

echo "Found " . count($models) . " models\n\n";

// Create batch replacements
$replacements = [];

foreach ($models as $index => $modelId) {
    $label = generateLabel($modelId);
    $class = $classes[$index];
    
    // Find the actual pattern to replace
    $pattern = "            '$modelId' => [
                'class' => " . $class . "Model::class,";
    
    $replacement = "            '$modelId' => [
                'class' => " . $class . "Model::class,
                'label' => '$label',";
    
    $replacements[] = [
        'modelId' => $modelId,
        'label' => $label,
        'oldPattern' => $pattern,
        'newPattern' => $replacement,
    ];
}

// Save to JSON for easier processing
file_put_contents('/tmp/model_replacements.json', json_encode($replacements, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

echo "Generated replacements. Sample:\n";
for ($i = 0; $i < min(5, count($replacements)); $i++) {
    echo "\n" . ($i + 1) . ". " . $replacements[$i]['modelId'] . ' => ' . $replacements[$i]['label'] . "\n";
}
echo "\nTotal replacements: " . count($replacements);
