<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class McpController
{
    public function __invoke(Request $request): JsonResponse|\Illuminate\Http\Response
    {
        if ($request->isMethod('OPTIONS')) {
            return response('', 204, [
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'POST, GET, OPTIONS',
                'Access-Control-Allow-Headers' => 'Content-Type, MCP-Protocol-Version, Accept',
                'Access-Control-Max-Age' => '86400',
            ]);
        }

        if ($request->isMethod('GET')) {
            return response()->json(['error' => 'Use POST for MCP JSON-RPC requests.'], 405, ['Allow' => 'POST, OPTIONS']);
        }

        $message = $request->json()->all();
        $id = $message['id'] ?? null;
        $method = $message['method'] ?? '';

        if (! is_string($method) || ! str_starts_with($method, 'notifications/')) {
            // A stateless Streamable HTTP-compatible JSON response for supported requests.
            if (! array_key_exists('jsonrpc', $message) || $message['jsonrpc'] !== '2.0') {
                return $this->error($id, -32600, 'Invalid JSON-RPC request');
            }
        }

        if ($method === 'notifications/initialized' || str_starts_with((string) $method, 'notifications/')) {
            return response()->json([], 202);
        }

        if ($method === 'initialize') {
            return response()->json([
                'jsonrpc' => '2.0', 'id' => $id,
                'result' => [
                    'protocolVersion' => '2025-06-18',
                    'capabilities' => ['tools' => ['listChanged' => false]],
                    'serverInfo' => ['name' => 'aabitech-agent-tools', 'title' => 'AabiTech Agent Tools', 'version' => '1.0.0'],
                    'instructions' => 'Read-only discovery tools for the public AabiTech website. No account or user data is accessed.',
                ],
            ]);
        }

        if ($method === 'ping') {
            return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => (object) []]);
        }

        if ($method === 'tools/list') {
            return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => ['tools' => $this->tools()]]);
        }

        if ($method === 'tools/call') {
            $name = data_get($message, 'params.name');
            $arguments = data_get($message, 'params.arguments', []);

            if ($name === 'aabitech_site_info') {
                return $this->result($id, [
                    'content' => [['type' => 'text', 'text' => "AabiTech (https://aabitech.com) offers free online tools for developers, students, writers, creators, and everyday tasks. Contact: iqbal@aabitech.com. Browse tools at https://aabitech.com/tools." ]],
                ]);
            }

            if ($name === 'aabitech_search_tools') {
                $query = trim((string) ($arguments['query'] ?? ''));
                if ($query === '' || mb_strlen($query) > 100) {
                    return $this->result($id, ['isError' => true, 'content' => [['type' => 'text', 'text' => 'Provide a search query of 1 to 100 characters.']]]);
                }

                $tools = Tool::query()->where('status', true)
                    ->where(function ($builder) use ($query) {
                        $builder->where('name', 'like', '%' . addcslashes($query, '%_') . '%')
                            ->orWhere('short_description', 'like', '%' . addcslashes($query, '%_') . '%');
                    })
                    ->orderBy('sort_order')->limit(10)
                    ->get(['name', 'slug', 'short_description']);

                $output = $tools->map(fn ($tool) => [
                    'name' => $tool->name,
                    'url' => 'https://aabitech.com/tools/' . $tool->slug,
                    'description' => $tool->short_description,
                ])->values()->all();

                return $this->result($id, ['content' => [['type' => 'text', 'text' => json_encode($output, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]]]);
            }

            return $this->error($id, -32602, 'Unknown tool');
        }

        return $this->error($id, -32601, 'Method not found');
    }

    private function tools(): array
    {
        return [
            ['name' => 'aabitech_site_info', 'title' => 'Get AabiTech site information', 'description' => 'Return public information and contact details for AabiTech.', 'inputSchema' => ['type' => 'object', 'properties' => (object) [], 'additionalProperties' => false]],
            ['name' => 'aabitech_search_tools', 'title' => 'Search AabiTech tools', 'description' => 'Search the public catalogue of active AabiTech tools by name or description. Read-only.', 'inputSchema' => ['type' => 'object', 'properties' => ['query' => ['type' => 'string', 'minLength' => 1, 'maxLength' => 100, 'description' => 'A tool name or task to search for.']], 'required' => ['query'], 'additionalProperties' => false]],
        ];
    }

    private function result(mixed $id, array $result): JsonResponse
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => $result]);
    }

    private function error(mixed $id, int $code, string $message): JsonResponse
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]], 200);
    }
}
