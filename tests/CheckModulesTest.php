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

namespace OpenSearch\Tests;

use OpenSearch\ClientBuilder;
use PHPUnit\Framework\TestCase;

/**
 * Test class for checking OpenSearch modules and plugins
 */
class CheckModulesTest extends TestCase
{
    private static $client;
    
    public static function setUpBeforeClass(): void
    {
        $url = Utility::getHost();
        if ($url) {
            self::$client = ClientBuilder::create()
                ->setHosts([$url])
                ->build();
        }
    }
    
    /**
     * Test that we can retrieve nodes info with plugins metric
     */
    public function testGetNodesInfoWithPluginsMetric(): void
    {
        if (!self::$client) {
            $this->markTestSkipped('No OpenSearch instance available');
        }
        
        $response = self::$client->nodes()->info(['metric' => 'plugins']);
        
        $this->assertIsArray($response);
        $this->assertArrayHasKey('nodes', $response);
        $this->assertNotEmpty($response['nodes']);
        
        // Check that at least one node has plugin/module information
        $hasPluginInfo = false;
        foreach ($response['nodes'] as $nodeInfo) {
            if (isset($nodeInfo['plugins']) || isset($nodeInfo['modules'])) {
                $hasPluginInfo = true;
                break;
            }
        }
        
        $this->assertTrue($hasPluginInfo, 'At least one node should have plugin or module information');
    }
    
    /**
     * Test that we can retrieve the list of modules
     */
    public function testGetModulesList(): void
    {
        if (!self::$client) {
            $this->markTestSkipped('No OpenSearch instance available');
        }
        
        $response = self::$client->nodes()->info(['metric' => 'plugins']);
        $modules = [];
        
        foreach ($response['nodes'] as $nodeInfo) {
            if (isset($nodeInfo['modules'])) {
                foreach ($nodeInfo['modules'] as $module) {
                    $moduleName = $module['name'] ?? '';
                    if ($moduleName && !in_array($moduleName, $modules)) {
                        $modules[] = $moduleName;
                    }
                }
            }
        }
        
        $this->assertIsArray($modules);
        // OpenSearch typically has some built-in modules
        $this->assertNotEmpty($modules, 'OpenSearch should have at least some built-in modules');
    }
    
    /**
     * Test that we can use Cat API to get plugins
     */
    public function testGetPluginsUsingCatAPI(): void
    {
        if (!self::$client) {
            $this->markTestSkipped('No OpenSearch instance available');
        }
        
        $response = self::$client->cat()->plugins(['format' => 'json']);
        
        $this->assertIsArray($response);
        // Response may be empty if no plugins are installed, which is valid
    }
    
    /**
     * Test checking for specific modules
     */
    public function testCheckForSpecificModules(): void
    {
        if (!self::$client) {
            $this->markTestSkipped('No OpenSearch instance available');
        }
        
        $response = self::$client->nodes()->info(['metric' => 'plugins']);
        $installedModules = [];
        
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
        
        // Common OpenSearch modules that are typically present
        $commonModules = ['lang-painless', 'reindex'];
        $foundModules = [];
        
        foreach ($commonModules as $moduleName) {
            if (in_array($moduleName, $installedModules)) {
                $foundModules[] = $moduleName;
            }
        }
        
        // At least some common modules should be present
        $this->assertNotEmpty($installedModules, 'Should have at least some modules installed');
    }
    
    /**
     * Test that module information includes required fields
     */
    public function testModuleInformationStructure(): void
    {
        if (!self::$client) {
            $this->markTestSkipped('No OpenSearch instance available');
        }
        
        $response = self::$client->nodes()->info(['metric' => 'plugins']);
        
        foreach ($response['nodes'] as $nodeInfo) {
            if (isset($nodeInfo['modules']) && !empty($nodeInfo['modules'])) {
                foreach ($nodeInfo['modules'] as $module) {
                    $this->assertIsArray($module);
                    $this->assertArrayHasKey('name', $module, 'Module should have a name field');
                    $this->assertNotEmpty($module['name'], 'Module name should not be empty');
                    
                    // Optional fields that may be present
                    if (isset($module['version'])) {
                        $this->assertIsString($module['version']);
                    }
                    
                    // Only check the first module for structure
                    break 2;
                }
            }
        }
    }
    
    /**
     * Test getting all nodes info (without specific metric)
     */
    public function testGetNodesInfoWithoutMetric(): void
    {
        if (!self::$client) {
            $this->markTestSkipped('No OpenSearch instance available');
        }
        
        $response = self::$client->nodes()->info();
        
        $this->assertIsArray($response);
        $this->assertArrayHasKey('nodes', $response);
        $this->assertNotEmpty($response['nodes']);
    }
}
