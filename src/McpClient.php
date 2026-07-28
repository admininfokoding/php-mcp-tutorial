<?php

namespace InfoKoding\Mcp;

/**
 * Class McpClient
 * Simulasi MCP Client / Host untuk mengirim request JSON-RPC 2.0 ke MCP Server.
 */
class McpClient
{
    public function __construct(private McpServer $server) {}

    public function listTools(): array
    {
        $payload = json_encode([
            "jsonrpc" => "2.0",
            "id"      => 1,
            "method"  => "tools/list"
        ]);

        $responseRaw = $this->server->handleRequest($payload);
        return json_decode($responseRaw, true);
    }

    public function callTool(string $toolName, array $arguments = []): array
    {
        $payload = json_encode([
            "jsonrpc" => "2.0",
            "id"      => 2,
            "method"  => "tools/call",
            "params"  => [
                "name"      => $toolName,
                "arguments" => $arguments
            ]
        ]);

        $responseRaw = $this->server->handleRequest($payload);
        return json_decode($responseRaw, true);
    }
}
