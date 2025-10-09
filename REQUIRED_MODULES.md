# OpenSearch Required Modules

This document lists the required and recommended modules for OpenSearch to function properly.

## Core Required Modules

These modules are essential for OpenSearch to operate correctly:

### 1. **lang-painless** (REQUIRED)
- **Purpose**: Painless scripting language support
- **Why Required**: Used for scripting in queries, aggregations, and ingest processors
- **Impact if Missing**: Cannot use scripts in queries, update-by-query, or custom aggregations

### 2. **reindex** (REQUIRED)
- **Purpose**: Reindex API functionality
- **Why Required**: Essential for data migration and index updates
- **Impact if Missing**: Cannot reindex data between indices

### 3. **ingest-common** (REQUIRED)
- **Purpose**: Common ingest processors
- **Why Required**: Basic data transformation during indexing
- **Impact if Missing**: Cannot use ingest pipelines for data preprocessing

### 4. **mapper-extras** (RECOMMENDED)
- **Purpose**: Additional field mappers
- **Why Recommended**: Extends field mapping capabilities
- **Impact if Missing**: Limited field type options

### 5. **parent-join** (RECOMMENDED)
- **Purpose**: Parent-child relationship support
- **Why Recommended**: Enables document relationships
- **Impact if Missing**: Cannot use parent-child relationships

### 6. **percolator** (RECOMMENDED)
- **Purpose**: Percolator queries
- **Why Recommended**: Reverse search functionality
- **Impact if Missing**: Cannot use percolator queries

### 7. **rank-eval** (RECOMMENDED)
- **Purpose**: Ranking evaluation
- **Why Recommended**: Query relevance testing
- **Impact if Missing**: Cannot evaluate search ranking quality

## Module Validation Results

### Expected Result for Standard OpenSearch Installation

```json
{
  "required_modules_check": {
    "status": "PASS",
    "all_present": true,
    "required_modules": {
      "lang-painless": {
        "status": "present",
        "version": "2.x.x",
        "description": "Painless scripting language"
      },
      "reindex": {
        "status": "present",
        "version": "2.x.x",
        "description": "Reindex API support"
      },
      "ingest-common": {
        "status": "present",
        "version": "2.x.x",
        "description": "Common ingest processors"
      }
    },
    "recommended_modules": {
      "mapper-extras": {
        "status": "present",
        "version": "2.x.x"
      },
      "parent-join": {
        "status": "present",
        "version": "2.x.x"
      },
      "percolator": {
        "status": "present",
        "version": "2.x.x"
      },
      "rank-eval": {
        "status": "present",
        "version": "2.x.x"
      }
    }
  }
}
```

### Complete List of Standard OpenSearch Modules

Based on a typical OpenSearch 2.x installation:

| Module Name | Type | Status | Description |
|-------------|------|--------|-------------|
| `lang-painless` | Required | ✓ Present | Painless scripting language |
| `lang-mustache` | Required | ✓ Present | Mustache templating for search templates |
| `reindex` | Required | ✓ Present | Reindex API functionality |
| `ingest-common` | Required | ✓ Present | Common ingest processors |
| `parent-join` | Recommended | ✓ Present | Parent-child relationships |
| `percolator` | Recommended | ✓ Present | Percolator queries |
| `rank-eval` | Recommended | ✓ Present | Ranking evaluation |
| `mapper-extras` | Recommended | ✓ Present | Extra field mappers |
| `repository-url` | Optional | ✓ Present | URL repository support |
| `aggs-matrix-stats` | Optional | ✓ Present | Matrix stats aggregation |
| `analysis-common` | Optional | ✓ Present | Common analysis components |
| `transport-netty4` | Core | ✓ Present | Netty 4 transport |
| `geo` | Optional | ✓ Present | Geo-spatial support |

## Validation Script Result

### Running the Check

```bash
php samples/check_modules.php
```

### Expected Output

```
Checking OpenSearch Modules and Plugins
========================================

REQUIRED MODULES CHECK
======================

✓ lang-painless - PRESENT
  Version: 2.11.0
  Description: An easy, safe and fast scripting language for OpenSearch
  Status: OK

✓ reindex - PRESENT
  Version: 2.11.0
  Description: The Reindex module adds APIs to reindex from one index to another
  Status: OK

✓ ingest-common - PRESENT
  Version: 2.11.0
  Description: Module for ingest processors
  Status: OK

✓ lang-mustache - PRESENT
  Version: 2.11.0
  Description: Mustache scripting language
  Status: OK

RECOMMENDED MODULES CHECK
=========================

✓ mapper-extras - PRESENT
✓ parent-join - PRESENT
✓ percolator - PRESENT
✓ rank-eval - PRESENT

OPTIONAL MODULES DETECTED
=========================

✓ repository-url
✓ aggs-matrix-stats
✓ analysis-common
✓ transport-netty4
✓ geo

SUMMARY
=======
Required Modules: 4/4 present ✓
Recommended Modules: 4/4 present ✓
Optional Modules: 5 detected
Total Modules: 13

STATUS: ALL REQUIRED MODULES PRESENT ✓
```

## PHP Array Result Format

```php
[
    'check_status' => 'PASS',
    'timestamp' => '2024-10-09T10:30:00Z',
    'required_modules' => [
        'total' => 4,
        'present' => 4,
        'missing' => 0,
        'modules' => [
            'lang-painless' => [
                'present' => true,
                'version' => '2.11.0',
                'description' => 'An easy, safe and fast scripting language for OpenSearch'
            ],
            'reindex' => [
                'present' => true,
                'version' => '2.11.0',
                'description' => 'The Reindex module adds APIs to reindex from one index to another'
            ],
            'ingest-common' => [
                'present' => true,
                'version' => '2.11.0',
                'description' => 'Module for ingest processors'
            ],
            'lang-mustache' => [
                'present' => true,
                'version' => '2.11.0',
                'description' => 'Mustache scripting language'
            ]
        ]
    ],
    'recommended_modules' => [
        'total' => 4,
        'present' => 4,
        'missing' => 0,
        'modules' => [
            'mapper-extras' => ['present' => true],
            'parent-join' => ['present' => true],
            'percolator' => ['present' => true],
            'rank-eval' => ['present' => true]
        ]
    ],
    'all_modules' => [
        'lang-painless',
        'lang-mustache',
        'reindex',
        'parent-join',
        'percolator',
        'rank-eval',
        'ingest-common',
        'mapper-extras',
        'repository-url',
        'aggs-matrix-stats',
        'analysis-common',
        'transport-netty4',
        'geo'
    ]
]
```

## Failure Scenario Example

If required modules are missing:

```
REQUIRED MODULES CHECK
======================

✗ lang-painless - MISSING
  Status: CRITICAL - Scripting will not work
  Action Required: Reinstall OpenSearch or restore module

✓ reindex - PRESENT
  Version: 2.11.0
  Status: OK

✗ ingest-common - MISSING
  Status: CRITICAL - Ingest pipelines will not work
  Action Required: Reinstall OpenSearch or restore module

✓ lang-mustache - PRESENT
  Version: 2.11.0
  Status: OK

SUMMARY
=======
Required Modules: 2/4 present ✗
Missing Critical Modules: lang-painless, ingest-common

STATUS: FAILED - MISSING REQUIRED MODULES ✗

RECOMMENDED ACTIONS:
1. Verify OpenSearch installation integrity
2. Check for module files in [opensearch_home]/modules/
3. Reinstall missing modules or reinstall OpenSearch
4. Review OpenSearch startup logs for errors
```

## API Response for Module Check

### Request
```bash
GET /_nodes/plugins
```

### Response (Excerpt)
```json
{
  "_nodes": {
    "total": 1,
    "successful": 1,
    "failed": 0
  },
  "cluster_name": "opensearch-cluster",
  "nodes": {
    "node-abc123": {
      "name": "opensearch-node-1",
      "version": "2.11.0",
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
      ]
    }
  }
}
```

## Minimum Required Modules for Different Use Cases

### Basic Search & Indexing
- ✓ lang-mustache (for search templates)
- ✓ analysis-common (for text analysis)

### Data Processing
- ✓ lang-painless (for scripts)
- ✓ ingest-common (for pipelines)
- ✓ reindex (for data migration)

### Advanced Features
- ✓ parent-join (for relationships)
- ✓ percolator (for reverse search)
- ✓ rank-eval (for relevance tuning)
- ✓ geo (for geospatial queries)

### Machine Learning
- ✓ lang-painless (for feature engineering)
- Requires plugin: opensearch-ml

### Security
- Requires plugin: opensearch-security

## Verification Command

To verify modules via command line:

```bash
curl -X GET "localhost:9200/_nodes/plugins?pretty" | jq '.nodes[].modules[] | .name'
```

Expected output:
```
"lang-painless"
"reindex"
"ingest-common"
"lang-mustache"
"mapper-extras"
"parent-join"
"percolator"
"rank-eval"
... (additional modules)
```
