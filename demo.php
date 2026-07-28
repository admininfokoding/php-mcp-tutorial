<?php

require_once __DIR__ . '/vendor/autoload.php';

use InfoKoding\Mcp\McpServer;
use InfoKoding\Mcp\McpClient;

echo "====================================================\n";
echo " DEMO MODEL CONTEXT PROTOCOL (MCP) CLIENT & SERVER \n";
echo "====================================================\n\n";

// 1. Inisialisasi & Daftarkan Tools ke MCP Server
$server = new McpServer();

$server->registerTool(
    "get_system_metrics",
    "Mengecek beban CPU, RAM, dan status Uptime server Linux",
    function (array $args) {
        return [
            "hostname" => gethostname() ?: "server-infokoding",
            "cpu_load" => sys_getloadavg(),
            "memory"   => "4.2 GB / 16.0 GB",
            "status"   => "HEALTHY"
        ];
    }
);

$server->registerTool(
    "query_mysql_status",
    "Mengecek statistik koneksi database MySQL",
    function (array $args) {
        return [
            "active_connections" => 14,
            "max_connections"    => 100,
            "queries_per_sec"    => 342
        ];
    }
);

// 2. Inisialisasi MCP Client (Host Agent)
$client = new McpClient($server);

// Step A: Minta daftar tools dari MCP Server
echo ">>> [STEP 1] MCP Client meminta daftar tools (tools/list)...\n";
$toolsList = $client->listTools();
print_r($toolsList);

echo "\n>>> [STEP 2] MCP Client memanggil tool get_system_metrics (tools/call)...\n";
$metricsResult = $client->callTool("get_system_metrics");
print_r($metricsResult);

echo "\n>>> [STEP 3] MCP Client memanggil tool query_mysql_status (tools/call)...\n";
$dbResult = $client->callTool("query_mysql_status");
print_r($dbResult);

echo "\nSelesai! MCP Server & Client berhasil berjalan.\n";
