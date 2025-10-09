# Checking OpenSearch Required Modules and Plugins

This document describes how to check for required modules and plugins in your OpenSearch cluster using the OpenSearch PHP client.

## Overview

OpenSearch has two types of extensions:

- **Modules**: Built-in features that come with OpenSearch (e.g., `lang-painless`, `reindex`)
- **Plugins**: Optional extensions that can be installed (e.g., `opensearch-security`, `opensearch-ml`)

## Methods to Check Modules and Plugins

### 1. Using Nodes Info API

The Nodes Info API with the `plugins` metric returns information about both modules and plugins:

```php
use OpenSearch\ClientBuilder;

$client = ClientBuilder::create()
    ->setHosts(['localhost:9200'])
    ->build();

// Get nodes info with plugins metric
$response = $client->nodes()->info(['metric' => 'plugins']);

// Extract modules from the response
$modules = [];
foreach ($response['nodes'] as $nodeId => $nodeInfo) {
    if (isset($nodeInfo['modules'])) {
        foreach ($nodeInfo['modules'] as $module) {
            $modules[] = $module['name'];
        }
    }
}

print_r($modules);
```

### 2. Using Cat API for Plugins

The Cat API provides a simpler way to get plugin information:

```php
// Get plugins list using Cat API
$response = $client->cat()->plugins(['format' => 'json']);

foreach ($response as $plugin) {
    echo $plugin['component'] . ' - ' . $plugin['version'] . "\n";
}
```

## Example: Check for Required Modules

Here's a complete example to check if required modules are installed:

```php
<?php

require 'vendor/autoload.php';

use OpenSearch\ClientBuilder;

$client = ClientBuilder::create()
    ->setHosts(['localhost:9200'])
    ->build();

function checkRequiredModules($client, array $requiredModules): array
{
    $response = $client->nodes()->info(['metric' => 'plugins']);
    $installedModules = [];
    
    // Extract all installed modules
    foreach ($response['nodes'] as $nodeInfo) {
        if (isset($nodeInfo['modules'])) {
            foreach ($nodeInfo['modules'] as $module) {
                $moduleName = $module['name'] ?? '';
                if ($moduleName && !in_array($moduleName, $installedModules)) {
                    $installedModules[] = $moduleName;
                }
            }
        }
    }
    
    // Check which required modules are present
    $result = [
        'all_present' => true,
        'missing' => [],
        'present' => []
    ];
    
    foreach ($requiredModules as $moduleName) {
        if (in_array($moduleName, $installedModules)) {
            $result['present'][] = $moduleName;
        } else {
            $result['missing'][] = $moduleName;
            $result['all_present'] = false;
        }
    }
    
    return $result;
}

// Example usage
$requiredModules = ['lang-painless', 'reindex', 'ingest-common'];
$check = checkRequiredModules($client, $requiredModules);

if ($check['all_present']) {
    echo "✓ All required modules are present!\n";
} else {
    echo "✗ Missing modules: " . implode(', ', $check['missing']) . "\n";
}

echo "Present modules: " . implode(', ', $check['present']) . "\n";
```

## Common OpenSearch Modules

Here are some common modules that are typically included with OpenSearch:

- `lang-painless` - Painless scripting language
- `reindex` - Reindex API
- `ingest-common` - Common ingest processors
- `lang-mustache` - Mustache templating
- `mapper-extras` - Extra field mappers
- `parent-join` - Parent-join field mapper
- `percolator` - Percolator module
- `rank-eval` - Ranking evaluation module
- `repository-url` - URL repository module

## Common OpenSearch Plugins

Common plugins that may be installed:

- `opensearch-security` - Security plugin
- `opensearch-ml` - Machine learning plugin
- `opensearch-knn` - K-nearest neighbors plugin
- `opensearch-sql` - SQL query support
- `opensearch-alerting` - Alerting plugin
- `opensearch-job-scheduler` - Job scheduler
- `opensearch-performance-analyzer` - Performance analyzer

## Running the Sample

A complete working example is provided in `samples/check_modules.php`:

```bash
php samples/check_modules.php
```

This will:
1. List all installed modules
2. List all installed plugins
3. Check for specific required modules
4. Check for specific required plugins

## Testing

Unit tests for module checking are available in `tests/CheckModulesTest.php`:

```bash
./vendor/bin/phpunit tests/CheckModulesTest.php
```

## API Reference

### Nodes Info API

```php
$client->nodes()->info([
    'metric' => 'plugins',      // Get plugin/module information
    'node_id' => '_all',         // Optional: specific node ID
    'flat_settings' => false     // Optional: flatten settings
]);
```

### Cat Plugins API

```php
$client->cat()->plugins([
    'format' => 'json',          // Get JSON response
    'v' => true,                 // Verbose output
    'h' => 'component,version'   // Specific headers
]);
```

## Response Structure

### Nodes Info Response

```json
{
  "nodes": {
    "node_id": {
      "name": "node-1",
      "modules": [
        {
          "name": "lang-painless",
          "version": "2.x.x",
          "description": "An easy, safe and fast scripting language for Elasticsearch"
        }
      ],
      "plugins": [
        {
          "name": "opensearch-security",
          "version": "2.x.x",
          "description": "Security plugin for OpenSearch"
        }
      ]
    }
  }
}
```

### Cat Plugins Response

```json
[
  {
    "id": "node-1",
    "name": "node-1",
    "component": "opensearch-security",
    "version": "2.x.x"
  }
]
```

## Error Handling

Always wrap API calls in try-catch blocks:

```php
try {
    $response = $client->nodes()->info(['metric' => 'plugins']);
    // Process response
} catch (\OpenSearch\Common\Exceptions\NoNodesAvailableException $e) {
    echo "No OpenSearch nodes available: " . $e->getMessage();
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
```

## See Also

- [OpenSearch Nodes API Documentation](https://opensearch.org/docs/latest/api-reference/nodes-apis/nodes-info/)
- [OpenSearch Cat API Documentation](https://opensearch.org/docs/latest/api-reference/cat/cat-plugins/)
- [OpenSearch Plugins](https://opensearch.org/docs/latest/install-and-configure/plugins/)
