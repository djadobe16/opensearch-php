<?php

declare(strict_types=1);

/**
 * Copyright OpenSearch Contributors
 * SPDX-License-Identifier: Apache-2.0
 *
 * OpenSearch PHP client
 *
 * @link      https://github.com/opensearch-project/opensearch-php/
 * @copyright Copyright (c) Elasticsearch B.V (https://www.elastic.co)
 * @license   http://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
 * @license   https://www.gnu.org/licenses/lgpl-2.1.html GNU Lesser General Public License, Version 2.1
 *
 * Licensed to Elasticsearch B.V under one or more agreements.
 * Elasticsearch B.V licenses this file to you under the Apache 2.0 License or
 * the GNU Lesser General Public License, Version 2.1, at your option.
 * See the LICENSE file in the project root for more information.
 */

require_once __DIR__ . '/../vendor/autoload.php';

use OpenSearch\ClientBuilder;

/**
 * Example: Check for required OpenSearch modules and plugins
 * 
 * This example demonstrates how to check which modules and plugins are installed
 * in your OpenSearch cluster and verify that required ones are present.
 */

// Create a client instance
$client = ClientBuilder::create()
    ->setHosts(['localhost:9200'])
    ->build();

/**
 * Check which plugins and modules are installed using the Nodes Info API
 * The 'plugins' metric returns information about both modules and plugins
 */
function getInstalledModulesAndPlugins($client): array
{
    try {
        $response = $client->nodes()->info(['metric' => 'plugins']);
        
        $modulesAndPlugins = [
            'modules' => [],
            'plugins' => []
        ];
        
        // Extract modules and plugins from each node
        foreach ($response['nodes'] as $nodeId => $nodeInfo) {
            if (isset($nodeInfo['modules'])) {
                foreach ($nodeInfo['modules'] as $module) {
                    $moduleName = $module['name'] ?? '';
                    if ($moduleName && !in_array($moduleName, $modulesAndPlugins['modules'])) {
                        $modulesAndPlugins['modules'][] = $moduleName;
                    }
                }
            }
            
            if (isset($nodeInfo['plugins'])) {
                foreach ($nodeInfo['plugins'] as $plugin) {
                    $pluginName = $plugin['name'] ?? '';
                    if ($pluginName && !in_array($pluginName, $modulesAndPlugins['plugins'])) {
                        $modulesAndPlugins['plugins'][] = $pluginName;
                    }
                }
            }
        }
        
        return $modulesAndPlugins;
    } catch (\Exception $e) {
        echo "Error retrieving modules and plugins: " . $e->getMessage() . "\n";
        return ['modules' => [], 'plugins' => []];
    }
}

/**
 * Check if required modules are installed
 */
function checkRequiredModules($client, array $requiredModules): array
{
    $installed = getInstalledModulesAndPlugins($client);
    $installedModules = $installed['modules'];
    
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

/**
 * Check if required plugins are installed
 */
function checkRequiredPlugins($client, array $requiredPlugins): array
{
    $installed = getInstalledModulesAndPlugins($client);
    $installedPlugins = $installed['plugins'];
    
    $result = [
        'all_present' => true,
        'missing' => [],
        'present' => []
    ];
    
    foreach ($requiredPlugins as $pluginName) {
        if (in_array($pluginName, $installedPlugins)) {
            $result['present'][] = $pluginName;
        } else {
            $result['missing'][] = $pluginName;
            $result['all_present'] = false;
        }
    }
    
    return $result;
}

/**
 * Alternative method using Cat API to get plugins information
 */
function getPluginsList($client): array
{
    try {
        $response = $client->cat()->plugins(['format' => 'json']);
        $plugins = [];
        
        foreach ($response as $plugin) {
            $pluginName = $plugin['component'] ?? $plugin['name'] ?? '';
            if ($pluginName && !in_array($pluginName, $plugins)) {
                $plugins[] = $pluginName;
            }
        }
        
        return $plugins;
    } catch (\Exception $e) {
        echo "Error retrieving plugins via Cat API: " . $e->getMessage() . "\n";
        return [];
    }
}

// Example usage
if (PHP_SAPI === 'cli') {
    echo "Checking OpenSearch Modules and Plugins\n";
    echo "========================================\n\n";
    
    // Get all installed modules and plugins
    try {
        $installed = getInstalledModulesAndPlugins($client);
        
        echo "Installed Modules:\n";
        if (!empty($installed['modules'])) {
            foreach ($installed['modules'] as $module) {
                echo "  - $module\n";
            }
        } else {
            echo "  (none found or unable to retrieve)\n";
        }
        
        echo "\nInstalled Plugins:\n";
        if (!empty($installed['plugins'])) {
            foreach ($installed['plugins'] as $plugin) {
                echo "  - $plugin\n";
            }
        } else {
            echo "  (none found or unable to retrieve)\n";
        }
        
        // Example: Check for specific required modules
        echo "\n\nChecking for specific modules:\n";
        $requiredModules = ['lang-painless', 'reindex'];
        $moduleCheck = checkRequiredModules($client, $requiredModules);
        
        if ($moduleCheck['all_present']) {
            echo "✓ All required modules are present\n";
        } else {
            echo "✗ Some required modules are missing:\n";
            foreach ($moduleCheck['missing'] as $missing) {
                echo "  - $missing (MISSING)\n";
            }
        }
        
        foreach ($moduleCheck['present'] as $present) {
            echo "  ✓ $present\n";
        }
        
        // Example: Check for specific required plugins
        echo "\n\nChecking for specific plugins:\n";
        $requiredPlugins = ['opensearch-security'];
        $pluginCheck = checkRequiredPlugins($client, $requiredPlugins);
        
        if ($pluginCheck['all_present']) {
            echo "✓ All required plugins are present\n";
            foreach ($pluginCheck['present'] as $present) {
                echo "  ✓ $present\n";
            }
        } else {
            echo "Note: Some plugins may not be installed:\n";
            foreach ($pluginCheck['missing'] as $missing) {
                echo "  - $missing (not found)\n";
            }
            foreach ($pluginCheck['present'] as $present) {
                echo "  ✓ $present\n";
            }
        }
        
        // Alternative: Get plugins list using Cat API
        echo "\n\nPlugins via Cat API:\n";
        $catPlugins = getPluginsList($client);
        if (!empty($catPlugins)) {
            foreach ($catPlugins as $plugin) {
                echo "  - $plugin\n";
            }
        } else {
            echo "  (none found or unable to retrieve)\n";
        }
        
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
        echo "\nNote: Make sure OpenSearch is running and accessible at localhost:9200\n";
    }
}
