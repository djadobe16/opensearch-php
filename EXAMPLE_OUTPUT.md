# Example Output: OpenSearch Module Check

This document shows example output from running the module check script.

## Running the Script

```bash
php samples/check_modules.php
```

## Expected Output

```
Checking OpenSearch Modules and Plugins
========================================

Installed Modules:
  - lang-painless
  - lang-mustache
  - reindex
  - parent-join
  - percolator
  - rank-eval
  - ingest-common
  - ingest-geoip
  - ingest-user-agent
  - mapper-extras
  - repository-url
  - aggs-matrix-stats
  - analysis-common
  - transport-netty4
  - geo

Installed Plugins:
  - opensearch-alerting
  - opensearch-anomaly-detection
  - opensearch-asynchronous-search
  - opensearch-cross-cluster-replication
  - opensearch-geospatial
  - opensearch-index-management
  - opensearch-job-scheduler
  - opensearch-knn
  - opensearch-ml
  - opensearch-notifications
  - opensearch-notifications-core
  - opensearch-observability
  - opensearch-performance-analyzer
  - opensearch-reports-scheduler
  - opensearch-security
  - opensearch-sql

Checking for specific modules:
✓ All required modules are present
  ✓ lang-painless
  ✓ reindex

Checking for specific plugins:
✓ All required plugins are present
  ✓ opensearch-security

Plugins via Cat API:
  - opensearch-alerting
  - opensearch-anomaly-detection
  - opensearch-asynchronous-search
  - opensearch-cross-cluster-replication
  - opensearch-geospatial
  - opensearch-index-management
  - opensearch-job-scheduler
  - opensearch-knn
  - opensearch-ml
  - opensearch-notifications
  - opensearch-notifications-core
  - opensearch-observability
  - opensearch-performance-analyzer
  - opensearch-reports-scheduler
  - opensearch-security
  - opensearch-sql
```

## Example with Missing Modules

If some required modules are not found:

```
Checking for specific modules:
✗ Some required modules are missing:
  - custom-module (MISSING)
  - another-module (MISSING)
  ✓ lang-painless
  ✓ reindex
```

## JSON Response Example

### Nodes Info API Response (with plugins metric)

```json
{
  "cluster_name": "opensearch-cluster",
  "nodes": {
    "abc123": {
      "name": "opensearch-node-1",
      "transport_address": "127.0.0.1:9300",
      "host": "127.0.0.1",
      "ip": "127.0.0.1",
      "version": "2.11.0",
      "build_hash": "4dcad6dd1fd45b6bd91f041a041829c8687278fa",
      "roles": [
        "cluster_manager",
        "data",
        "ingest",
        "remote_cluster_client"
      ],
      "modules": [
        {
          "name": "lang-painless",
          "version": "2.11.0",
          "opensearch_version": "2.11.0",
          "java_version": "11",
          "description": "An easy, safe and fast scripting language for OpenSearch",
          "classname": "org.opensearch.painless.PainlessPlugin",
          "has_native_controller": false
        },
        {
          "name": "reindex",
          "version": "2.11.0",
          "opensearch_version": "2.11.0",
          "java_version": "11",
          "description": "The Reindex module adds APIs to reindex from one index to another or update documents in place.",
          "classname": "org.opensearch.index.reindex.ReindexPlugin",
          "has_native_controller": false
        },
        {
          "name": "ingest-common",
          "version": "2.11.0",
          "opensearch_version": "2.11.0",
          "java_version": "11",
          "description": "Module for ingest processors that do not require additional security permissions or have large dependencies and resources",
          "classname": "org.opensearch.ingest.common.IngestCommonPlugin",
          "has_native_controller": false
        }
      ],
      "plugins": [
        {
          "name": "opensearch-security",
          "version": "2.11.0.0",
          "opensearch_version": "2.11.0",
          "java_version": "11",
          "description": "Provide access control related features for OpenSearch 2.11.0",
          "classname": "org.opensearch.security.OpenSearchSecurityPlugin",
          "has_native_controller": false
        },
        {
          "name": "opensearch-ml",
          "version": "2.11.0.0",
          "opensearch_version": "2.11.0",
          "java_version": "11",
          "description": "Machine learning plugin for OpenSearch",
          "classname": "org.opensearch.ml.MachineLearningPlugin",
          "has_native_controller": false
        }
      ]
    }
  }
}
```

### Cat Plugins API Response

```json
[
  {
    "id": "abc123",
    "name": "opensearch-node-1",
    "component": "opensearch-alerting",
    "version": "2.11.0.0"
  },
  {
    "id": "abc123",
    "name": "opensearch-node-1",
    "component": "opensearch-security",
    "version": "2.11.0.0"
  },
  {
    "id": "abc123",
    "name": "opensearch-node-1",
    "component": "opensearch-ml",
    "version": "2.11.0.0"
  }
]
```

## Programmatic Usage

### Example 1: Simple Module Check

```php
$modules = [];
$response = $client->nodes()->info(['metric' => 'plugins']);

foreach ($response['nodes'] as $nodeInfo) {
    if (isset($nodeInfo['modules'])) {
        foreach ($nodeInfo['modules'] as $module) {
            $modules[] = $module['name'];
        }
    }
}

print_r($modules);
// Output: Array ( [0] => lang-painless [1] => reindex [2] => ingest-common ... )
```

### Example 2: Check Specific Module

```php
$requiredModule = 'lang-painless';
$response = $client->nodes()->info(['metric' => 'plugins']);
$found = false;

foreach ($response['nodes'] as $nodeInfo) {
    if (isset($nodeInfo['modules'])) {
        foreach ($nodeInfo['modules'] as $module) {
            if ($module['name'] === $requiredModule) {
                $found = true;
                break 2;
            }
        }
    }
}

if ($found) {
    echo "✓ Module '$requiredModule' is installed\n";
} else {
    echo "✗ Module '$requiredModule' is NOT installed\n";
}
```

### Example 3: Get Plugin Versions

```php
$response = $client->cat()->plugins(['format' => 'json']);

foreach ($response as $plugin) {
    echo sprintf(
        "Node: %s | Plugin: %s | Version: %s\n",
        $plugin['name'],
        $plugin['component'],
        $plugin['version']
    );
}
```

## Use Cases

### 1. Verify Required Modules Before Operations

```php
// Before running a reindex operation, verify the reindex module exists
$modules = getInstalledModules($client);
if (!in_array('reindex', $modules)) {
    throw new Exception('Reindex module is not available');
}
```

### 2. Check for Security Plugin

```php
// Verify security plugin is installed before attempting security operations
$plugins = getInstalledPlugins($client);
if (!in_array('opensearch-security', $plugins)) {
    echo "Warning: Security plugin not installed. Security features unavailable.\n";
}
```

### 3. Feature Detection

```php
// Check if ML plugin is available before using ML features
$plugins = getInstalledPlugins($client);
$mlAvailable = in_array('opensearch-ml', $plugins);

if ($mlAvailable) {
    // Use ML features
    $client->ml()->getModel(['id' => 'my-model']);
} else {
    echo "ML features not available\n";
}
```

## Error Scenarios

### Connection Error
```
Error: No alive nodes found in your cluster
Note: Make sure OpenSearch is running and accessible at localhost:9200
```

### Authentication Error
```
Error: {"error":{"root_cause":[{"type":"security_exception","reason":"no permissions for [cluster:monitor/nodes/info] and User [name=anonymous, backend_roles=[], requestedTenant=null]"}]
Note: Check your authentication credentials
```

### Missing Metric
```
// If 'plugins' metric is not specified, the response may not include module/plugin info
// Always specify metric => 'plugins' to get module and plugin information
```
