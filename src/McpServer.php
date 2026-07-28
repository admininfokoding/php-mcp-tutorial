<?php

namespace InfoKoding\Mcp;

/**
 * Class McpServer
 * Implementasi sederhana MCP Server berbasis JSON-RPC 2.0 untuk AI Agent PHP.
 */
class McpServer
{
    private array $tools = [];

    public function registerTool(string $name, string $description, callable $handler): void
    {
        $this->tools[$name] = [
            "description" => $description,
            "handler"     => $handler
        ];
    }

    public function handleRequest(string $jsonRpcInput): string
    {
        $req = json_decode($jsonRpcInput, true);
        if (!$req || !isset($req["jsonrpc"])) {
            return json_encode(["jsonrpc" => "2.0", "id" => null, "error" => ["code" => -32700, "message" => "Parse error"]]);
        }

        $method = $req["method"] ?? "";
        $id     = $req["id"] ?? 1;

        // Handler: tools/list
        if ($method === "tools/list") {
            $formattedTools = [];
            foreach ($this->tools as $name => $tool) {
                $formattedTools[] = [
                    "name"        => $name,
                    "description" => $tool["description"]
                ];
            }
            return json_encode([
                "jsonrpc" => "2.0",
                "id"      => $id,
                "result"  => ["tools" => $formattedTools]
            ], JSON_PRETTY_PRINT);
        }

        // Handler: tools/call
        if ($method === "tools/call") {
            $toolName = $req["params"]["name"] ?? "";
            $args     = $req["params"]["arguments"] ?? [];

            if (isset($this->tools[$toolName])) {
                try {
                    $output = ($this->tools[$toolName]["handler"])($args);
                    return json_encode([
                        "jsonrpc" => "2.0",
                        "id"      => $id,
                        "result"  => [
                            "content" => [
                                [
                                    "type" => "text",
                                    "text" => json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                                ]
                            ]
                        ]
                    ], JSON_PRETTY_PRINT);
                } catch (\Throwable $e) {
                    return json_encode([
                        "jsonrpc" => "2.0",
                        "id"      => $id,
                        "error"   => ["code" => -32603, "message" => "Internal tool error: " . $e->getMessage()]
                    ], JSON_PRETTY_PRINT);
                }
            }
        }

        return json_encode([
            "jsonrpc" => "2.0",
            "id"      => $id,
            "error"   => ["code" => -32601, "message" => "Method '$method' not found"]
        ], JSON_PRETTY_PRINT);
    }
}
