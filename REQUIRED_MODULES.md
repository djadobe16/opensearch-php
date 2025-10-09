# OpenSearch PHP Client - Required Modules

This document lists all required PHP modules and dependencies for the OpenSearch PHP Client.

## Required PHP Version
- **PHP**: `^8.0` (PHP 8.0 or higher)

## Required PHP Extensions

### 1. ext-json
- **Version**: `>=1.3.7`
- **Purpose**: JSON encoding and decoding for OpenSearch API requests and responses
- **Installation**:
  - Usually bundled with PHP
  - Ubuntu/Debian: `sudo apt-get install php-json`
  - CentOS/RHEL: `sudo yum install php-json`
  - macOS: Included with PHP

### 2. ext-curl
- **Version**: `*` (any version)
- **Purpose**: HTTP client for making requests to OpenSearch
- **Installation**:
  - Ubuntu/Debian: `sudo apt-get install php-curl`
  - CentOS/RHEL: `sudo yum install php-curl`
  - macOS: `brew install curl` (usually included)

## Required Composer Packages

### Core Dependencies
1. **ezimuel/ringphp**: `^1.2.2`
   - PHP HTTP client abstraction library
   
2. **psr/log**: `^1|^2|^3`
   - PSR-3 logger interface
   
3. **symfony/yaml**: `*`
   - YAML parser for configuration files

## Optional/Development Extensions

### ext-zip
- **Purpose**: Required for development tasks
- **When Needed**: Only in `require-dev` dependencies
- **Installation**:
  - Ubuntu/Debian: `sudo apt-get install php-zip`
  - CentOS/RHEL: `sudo yum install php-zip`

## Suggested Packages (Optional)

### monolog/monolog
- **Purpose**: Allows for client-level logging and tracing
- **Installation**: `composer require monolog/monolog`

### aws/aws-sdk-php
- **Version**: `^3.0.0`
- **Purpose**: Required for AWS SigV4 authentication (OpenSearch Service)
- **Installation**: `composer require aws/aws-sdk-php`

## Verification

### Quick Check
To verify all required modules are installed, run:

```bash
php -m | grep -E "(json|curl)"
```

### Comprehensive Check
Use the provided `check_required_modules.php` script:

```bash
php check_required_modules.php
```

This script will check:
- PHP version
- Required PHP extensions
- Composer dependencies
- Optional extensions

### Manual Verification

1. **Check PHP version**:
   ```bash
   php -v
   ```

2. **List all loaded extensions**:
   ```bash
   php -m
   ```

3. **Check specific extension**:
   ```bash
   php -r "echo extension_loaded('curl') ? 'curl is loaded' : 'curl is NOT loaded';"
   php -r "echo extension_loaded('json') ? 'json is loaded' : 'json is NOT loaded';"
   ```

4. **Check Composer dependencies**:
   ```bash
   composer show
   ```

## Installation Steps

### 1. Install PHP 8.0+
```bash
# Ubuntu/Debian
sudo apt-get update
sudo apt-get install php8.1

# CentOS/RHEL
sudo yum install php81

# macOS
brew install php@8.1
```

### 2. Install Required Extensions
```bash
# Ubuntu/Debian
sudo apt-get install php8.1-json php8.1-curl

# CentOS/RHEL
sudo yum install php81-json php81-curl

# macOS (usually included with PHP)
# If needed: brew install php@8.1
```

### 3. Install Composer Dependencies
```bash
composer install
```

## Troubleshooting

### Issue: "OpenSearch-PHP requires cURL"
**Solution**: Install the curl extension:
```bash
sudo apt-get install php-curl
# or
sudo yum install php-curl
```

### Issue: "Call to undefined function json_encode()"
**Solution**: Install the json extension:
```bash
sudo apt-get install php-json
# or
sudo yum install php-json
```

### Issue: Composer dependencies not found
**Solution**: Run composer install:
```bash
composer install
```

## References

- Main configuration: `composer.json`
- Client Builder: `src/OpenSearch/ClientBuilder.php`
- User Guide: [USER_GUIDE.md](USER_GUIDE.md)
- Developer Guide: [DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md)
