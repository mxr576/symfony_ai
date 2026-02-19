<?php

require_once '/workspaces/ai/vendor/autoload.php';

use Symfony\AI\Platform\Model;
use Symfony\AI\Platform\Capability;
use Symfony\AI\Platform\Bridge\Anthropic\ModelCatalog;

echo "Testing Model class with label...\n\n";

// Test 1: Create a model with label
try {
    $model = new Model(
        'test-model',
        'Test Model Label',
        [Capability::INPUT_MESSAGES],
        []
    );
    
    echo "✓ Model created successfully\n";
    echo "  Name: {$model->getName()}\n";
    echo "  Label: {$model->getLabel()}\n";
    echo "  Has getLabel() method: " . (method_exists($model, 'getLabel') ? 'Yes' : 'No') . "\n\n";
} catch (Exception $e) {
    echo "✗ Error creating model: {$e->getMessage()}\n\n";
}

// Test 2: Try with empty label (should throw exception)
echo "Testing that empty label throws exception...\n";
try {
    $model = new Model(
        'test-model',
        '',
        [Capability::INPUT_MESSAGES],
        []
    );
    echo "✗ Should have thrown exception for empty label\n\n";
} catch (Symfony\AI\Platform\Exception\InvalidArgumentException $e) {
    echo "✓ Correctly threw exception: {$e->getMessage()}\n\n";
}

// Test 3: Try to get a model from Anthropic catalog
echo "Testing Anthropic catalog...\n";
try {
    $catalog = new ModelCatalog();
    $model = $catalog->getModel('claude-3-5-haiku-20241022');
    
    echo "✓ Model retrieved from Anthropic catalog\n";
    echo "  Name: {$model->getName()}\n";
    echo "  Label: {$model->getLabel()}\n";
    echo "  Capabilities: " . count($model->getCapabilities()) . "\n\n";
} catch (Exception $e) {
    echo "✗ Error: {$e->getMessage()}\n\n";
}

// Test 4: Check getModels() returns label info
echo "Testing getModels() includes labels...\n";
try {
    $catalog = new ModelCatalog();
    $models = $catalog->getModels();
    
    if (isset($models['claude-3-5-haiku-20241022'])) {
        $modelInfo = $models['claude-3-5-haiku-20241022'];
        echo "✓ Model info from getModels():\n";
        echo "  class: " . (isset($modelInfo['class']) ? 'Present' : 'Missing') . "\n";
        echo "  label: " . (isset($modelInfo['label']) ? 'Present ("' . $modelInfo['label'] . '")' : 'Missing') . "\n";
        echo "  capabilities: " . (isset($modelInfo['capabilities']) ? 'Present' : 'Missing') . "\n";
    }
} catch (Exception $e) {
    echo "✗ Error: {$e->getMessage()}\n";
}

echo "\n✨ Tests completed!\n";
