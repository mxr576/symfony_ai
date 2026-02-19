<?php
// Function to convert model ID to human-readable label
function generateLabel(string $modelId): string {
    // Remove :free, :exacto modifiers
    $clean = preg_replace('/:(free|exacto|extended|thinking)$/', '', $modelId);
    
    // Split by / to get provider and model part
    $parts = explode('/', $clean);
    if (count($parts) === 2) {
        $provider = $parts[0];
        $model = $parts[1];
    } else {
        $model = $clean;
    }
    
    // Handle special cases with uppercase
    $model = str_replace('gpt-', 'GPT ', $model);
    $model = str_replace('gpt-4o', 'GPT 4o', $model);
    $model = str_replace('gpt-4turbo', 'GPT 4 Turbo', $model);
    $model = str_replace('gpt-4-', 'GPT 4 ', $model);
    $model = str_replace('gpt-3.5', 'GPT 3.5', $model);
    
    // Convert basic names
    $model = str_ireplace('gemini-', 'Gemini ', $model);
    $model = str_ireplace('claude-', 'Claude ', $model);
    $model = str_ireplace('llama-', 'Llama ', $model);
    $model = str_ireplace('mistral-', 'Mistral ', $model);
    $model = str_ireplace('deepseek-', 'DeepSeek ', $model);
    $model = str_ireplace('grok-', 'Grok ', $model);
    $model = str_ireplace('qwq-', 'QwQ ', $model);
    $model = str_ireplace('cogito-', 'Cogito ', $model);
    $model = str_ireplace('qwen', 'Qwen', $model);
    
    // Convert hyphens and underscores to spaces (but be careful with versions)
    $model = preg_replace('/[-_](?![\d])/', ' ', $model);
    $model = str_replace('-', ' ', $model);
    $model = str_replace('_', ' ', $model);
    
    // Capitalize words
    $model = ucwords(strtolower($model));
    
    // Clean up extra spaces and special patterns
    $model = preg_replace('/\s+/', ' ', $model);
    $model = trim($model);
    
    // Fix some common patterns
    $model = str_replace('Gpt ', 'GPT ', $model);
    $model = str_replace('gpt ', 'GPT ', $model);
    
    return $model;
}

// Read the file and extract all models
$filePath = '/workspaces/ai/src/platform/src/Bridge/OpenRouter/ModelCatalog.php';
$content = file_get_contents($filePath);

// Find all model entries with their class
preg_match_all("/\n\s+'([^']+)'\s+=>\s+\[\n\s+'class'\s+=>\s+(CompletionsModel|EmbeddingsModel)::class,/", $content, $matches);

$models = $matches[1];
$classes = $matches[2];

echo "Total models found: " . count($models) . "\n\n";

// Group replacements into batches of 20
$batchSize = 20;
$batches = [];
$currentBatch = [];
$batchNum = 1;

foreach ($models as $index => $modelId) {
    $label = generateLabel($modelId);
    $class = $classes[$index];
    
    $oldString = "            '$modelId' => [
                'class' => " . $class . "Model::class,
                'capabilities' => [";
    
    $newString = "            '$modelId' => [
                'class' => " . $class . "Model::class,
                'label' => '$label',
                'capabilities' => [";
    
    $currentBatch[] = [
        'filePath' => $filePath,
        'oldString' => $oldString,
        'newString' => $newString,
    ];
    
    if (count($currentBatch) >= $batchSize) {
        $batches[] = $currentBatch;
        $currentBatch = [];
        echo "Batch $batchNum prepared (" . count($batches[$batchNum-1]) . " models)\n";
        $batchNum++;
    }
}

// Add remaining models
if (!empty($currentBatch)) {
    $batches[] = $currentBatch;
    echo "Batch $batchNum prepared (" . count($currentBatch) . " models)\n";
}

echo "\nTotal batches: " . count($batches) . "\n";
echo "Sample replacements from batch 1:\n";
for ($i = 0; $i < min(3, count($batches[0])); $i++) {
    preg_match("/'([^']+)'/", $batches[0][$i]['oldString'], $m);
    echo "  - " . $m[1] . "\n";
}

// Save batches as JSON for reference
file_put_contents('/tmp/batches.json', json_encode($batches, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "\nBatches saved to /tmp/batches.json\n";
echo "Total replacements: " . (count($batches) * $batchSize - (count($currentBatch) > 0 ? 0 : 0) + count($currentBatch)) . "\n";
