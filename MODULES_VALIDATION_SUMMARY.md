# OpenSearch Required Modules - Validation Summary

## Quick Reference: Required Modules

### ✅ CRITICAL MODULES (Must be present)

| Module | Purpose | Impact if Missing |
|--------|---------|-------------------|
| **lang-painless** | Scripting language | ❌ No scripts, update-by-query fails |
| **reindex** | Data migration | ❌ Cannot reindex data |
| **ingest-common** | Data pipelines | ❌ Ingest pipelines fail |
| **lang-mustache** | Search templates | ❌ Cannot use search templates |

### ⭐ RECOMMENDED MODULES (Should be present)

| Module | Purpose | Impact if Missing |
|--------|---------|-------------------|
| **mapper-extras** | Extended field types | ⚠️ Limited mapping options |
| **parent-join** | Document relationships | ⚠️ No parent-child queries |
| **percolator** | Reverse search | ⚠️ No percolator queries |
| **rank-eval** | Relevance testing | ⚠️ Cannot test ranking |

## Validation Result Format

```
╔════════════════════════════════════════════════╗
║   OPENSEARCH REQUIRED MODULES CHECK RESULT     ║
╚════════════════════════════════════════════════╝

CRITICAL MODULES (4/4) ✓
├── ✓ lang-painless      [v2.11.0] - Scripting language
├── ✓ reindex            [v2.11.0] - Data migration  
├── ✓ ingest-common      [v2.11.0] - Ingest pipelines
└── ✓ lang-mustache      [v2.11.0] - Search templates

RECOMMENDED MODULES (4/4) ✓
├── ✓ mapper-extras      [v2.11.0] - Extended mappers
├── ✓ parent-join        [v2.11.0] - Relationships
├── ✓ percolator         [v2.11.0] - Reverse search
└── ✓ rank-eval          [v2.11.0] - Ranking eval

ADDITIONAL MODULES (5 detected)
├── ✓ repository-url
├── ✓ aggs-matrix-stats
├── ✓ analysis-common
├── ✓ transport-netty4
└── ✓ geo

╔════════════════════════════════════════════════╗
║  STATUS: PASS ✓                                ║
║  All required modules are present              ║
╚════════════════════════════════════════════════╝
```

## JSON Result

```json
{
  "validation": {
    "status": "PASS",
    "timestamp": "2024-10-09T10:30:00Z",
    "opensearch_version": "2.11.0",
    "critical_modules": {
      "required": 4,
      "present": 4,
      "missing": 0,
      "pass": true,
      "details": {
        "lang-painless": {
          "present": true,
          "version": "2.11.0",
          "required": true
        },
        "reindex": {
          "present": true,
          "version": "2.11.0",
          "required": true
        },
        "ingest-common": {
          "present": true,
          "version": "2.11.0",
          "required": true
        },
        "lang-mustache": {
          "present": true,
          "version": "2.11.0",
          "required": true
        }
      }
    },
    "recommended_modules": {
      "required": 4,
      "present": 4,
      "missing": 0,
      "pass": true,
      "details": {
        "mapper-extras": {"present": true, "version": "2.11.0"},
        "parent-join": {"present": true, "version": "2.11.0"},
        "percolator": {"present": true, "version": "2.11.0"},
        "rank-eval": {"present": true, "version": "2.11.0"}
      }
    },
    "summary": {
      "total_modules": 13,
      "critical_present": 4,
      "recommended_present": 4,
      "additional_present": 5,
      "health": "HEALTHY"
    }
  }
}
```

## Command Line Check

```bash
# Check all modules
curl -s http://localhost:9200/_nodes/plugins | jq -r '.nodes[].modules[].name' | sort -u

# Expected output:
aggs-matrix-stats
analysis-common
geo
ingest-common
lang-mustache
lang-painless
mapper-extras
parent-join
percolator
rank-eval
reindex
repository-url
transport-netty4
```

## PHP Implementation Result

```php
<?php
$result = checkRequiredModules($client);

// Output:
Array
(
    [status] => PASS
    [all_required_present] => 1
    [critical] => Array
        (
            [lang-painless] => Array
                (
                    [present] => 1
                    [version] => 2.11.0
                    [description] => Painless scripting language
                    [status] => OK
                )
            [reindex] => Array
                (
                    [present] => 1
                    [version] => 2.11.0
                    [description] => Reindex API
                    [status] => OK
                )
            [ingest-common] => Array
                (
                    [present] => 1
                    [version] => 2.11.0
                    [description] => Common ingest processors
                    [status] => OK
                )
            [lang-mustache] => Array
                (
                    [present] => 1
                    [version] => 2.11.0
                    [description] => Mustache templating
                    [status] => OK
                )
        )
    [recommended] => Array
        (
            [mapper-extras] => Array([present] => 1, [version] => 2.11.0)
            [parent-join] => Array([present] => 1, [version] => 2.11.0)
            [percolator] => Array([present] => 1, [version] => 2.11.0)
            [rank-eval] => Array([present] => 1, [version] => 2.11.0)
        )
    [summary] => Array
        (
            [total_critical] => 4
            [critical_present] => 4
            [critical_missing] => 0
            [total_recommended] => 4
            [recommended_present] => 4
            [recommended_missing] => 0
            [health_status] => HEALTHY
        )
)
```

## Exit Codes

- **0**: All required modules present ✓
- **1**: One or more critical modules missing ✗
- **2**: Connection error to OpenSearch
- **3**: Authentication/permission error

## Action Items Based on Results

### If PASS (All modules present)
```
✓ System is ready for production
✓ All core features available
✓ No action required
```

### If FAIL (Missing critical modules)
```
✗ IMMEDIATE ACTION REQUIRED:

1. Identify missing modules
2. Check OpenSearch logs: [opensearch_home]/logs/
3. Verify installation: [opensearch_home]/modules/
4. Reinstall OpenSearch if necessary
5. Do NOT use in production until resolved
```

### If WARNING (Missing recommended modules)
```
⚠️ RECOMMENDED ACTIONS:

1. Review use cases requiring missing modules
2. Plan module installation
3. Test functionality before production
4. Document limitations
```

## Quick Test

```bash
# Test using the provided script
cd samples
php check_modules.php

# Or using curl + jq
curl -s localhost:9200/_nodes/plugins | \
  jq -r '.nodes[].modules[] | select(.name | 
  IN("lang-painless","reindex","ingest-common","lang-mustache")) | 
  "\(.name): PRESENT"'

# Expected:
lang-painless: PRESENT
reindex: PRESENT
ingest-common: PRESENT
lang-mustache: PRESENT
```
