#!/usr/bin/env php
<?php

/**
 * Script to check if all required PHP extensions for OpenSearch PHP client are installed
 */

echo "Checking OpenSearch PHP Client Required Modules\n";
echo str_repeat("=", 50) . "\n\n";

$allPassed = true;

// Required extensions from composer.json
$requiredExtensions = [
    'json' => '>=1.3.7',
    'curl' => '*',
];

// Check PHP version
echo "1. Checking PHP Version:\n";
$requiredPhpVersion = '8.0.0';
$currentPhpVersion = PHP_VERSION;
if (version_compare($currentPhpVersion, $requiredPhpVersion, '>=')) {
    echo "   ✓ PHP Version: {$currentPhpVersion} (required: ^8.0)\n";
} else {
    echo "   ✗ PHP Version: {$currentPhpVersion} (required: ^8.0)\n";
    $allPassed = false;
}
echo "\n";

// Check required extensions
echo "2. Checking Required Extensions:\n";
foreach ($requiredExtensions as $extension => $version) {
    if (extension_loaded($extension)) {
        $extVersion = phpversion($extension);
        if ($version !== '*' && $extVersion) {
            // Check version requirement
            $versionCheck = str_replace('>=', '', $version);
            if (version_compare($extVersion, $versionCheck, '>=')) {
                echo "   ✓ {$extension}: {$extVersion} (required: {$version})\n";
            } else {
                echo "   ✗ {$extension}: {$extVersion} (required: {$version})\n";
                $allPassed = false;
            }
        } else {
            echo "   ✓ {$extension}: " . ($extVersion ?: 'installed') . "\n";
        }
    } else {
        echo "   ✗ {$extension}: NOT INSTALLED (required: {$version})\n";
        $allPassed = false;
    }
}
echo "\n";

// Check suggested/optional extensions
echo "3. Checking Optional/Suggested Extensions:\n";
$optionalExtensions = [
    'zip' => 'For development (required-dev)',
];

foreach ($optionalExtensions as $extension => $description) {
    if (extension_loaded($extension)) {
        $extVersion = phpversion($extension);
        echo "   ✓ {$extension}: " . ($extVersion ?: 'installed') . " - {$description}\n";
    } else {
        echo "   - {$extension}: NOT INSTALLED - {$description}\n";
    }
}
echo "\n";

// Check Composer dependencies
echo "4. Checking Composer Dependencies:\n";
$composerLockExists = file_exists(__DIR__ . '/vendor/composer/installed.json');
if ($composerLockExists) {
    echo "   ✓ Composer dependencies are installed\n";
    
    $installed = json_decode(file_get_contents(__DIR__ . '/vendor/composer/installed.json'), true);
    $packages = $installed['packages'] ?? [];
    
    $requiredPackages = [
        'ezimuel/ringphp' => '^1.2.2',
        'psr/log' => '^1|^2|^3',
        'symfony/yaml' => '*',
    ];
    
    echo "   Checking required packages:\n";
    foreach ($requiredPackages as $package => $versionConstraint) {
        $found = false;
        foreach ($packages as $installedPackage) {
            if ($installedPackage['name'] === $package) {
                $found = true;
                echo "   ✓ {$package}: {$installedPackage['version']}\n";
                break;
            }
        }
        if (!$found) {
            echo "   ✗ {$package}: NOT INSTALLED (required: {$versionConstraint})\n";
            $allPassed = false;
        }
    }
} else {
    echo "   ✗ Composer dependencies not installed. Run 'composer install'\n";
    $allPassed = false;
}
echo "\n";

// Summary
echo str_repeat("=", 50) . "\n";
if ($allPassed) {
    echo "✓ All required modules are installed!\n";
    exit(0);
} else {
    echo "✗ Some required modules are missing. Please install them.\n";
    echo "\nTo install missing PHP extensions, use:\n";
    echo "  - For Ubuntu/Debian: sudo apt-get install php-<extension>\n";
    echo "  - For CentOS/RHEL: sudo yum install php-<extension>\n";
    echo "  - For macOS: brew install php-<extension>\n";
    echo "\nTo install Composer dependencies: composer install\n";
    exit(1);
}
