<?php

use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', SitemapController::class)
    ->name('sitemap');

Route::match(['GET', 'POST', 'OPTIONS'], '/mcp', \App\Http\Controllers\McpController::class)
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('mcp');

Route::get('/.well-known/mcp/server-card.json', function () {
    return response()->json([
        '$schema' => 'https://static.modelcontextprotocol.io/schemas/mcp-server-card/v1.json',
        'version' => '1.0',
        'protocolVersion' => '2025-06-18',
        'serverInfo' => [
            'name' => 'aabitech-agent-tools',
            'title' => 'AabiTech Agent Tools',
            'version' => '1.0.0',
        ],
        'description' => 'Read-only discovery and search for the public AabiTech online tools catalogue.',
        'documentationUrl' => 'https://aabitech.com/tools',
        'transport' => ['type' => 'streamable-http', 'endpoint' => 'https://aabitech.com/mcp'],
        'capabilities' => ['tools' => ['listChanged' => false]],
        'authentication' => ['required' => false, 'schemes' => []],
        'instructions' => 'Only public site metadata and active tool listings are exposed. No write operations or personal data are available.',
        'tools' => [
            ['name' => 'aabitech_site_info', 'description' => 'Return public information and contact details for AabiTech.', 'inputSchema' => ['type' => 'object', 'properties' => (object) [], 'additionalProperties' => false]],
            ['name' => 'aabitech_search_tools', 'description' => 'Search the public catalogue of active AabiTech tools by name or description. Read-only.', 'inputSchema' => ['type' => 'object', 'properties' => ['query' => ['type' => 'string', 'minLength' => 1, 'maxLength' => 100]], 'required' => ['query'], 'additionalProperties' => false]],
        ],
    ], 200, [
        'Cache-Control' => 'public, max-age=3600',
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        'Access-Control-Allow-Headers' => 'Content-Type',
    ]);
})->name('mcp.server-card');

Route::options('/.well-known/mcp/server-card.json', function () {
    return response('', 204, [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        'Access-Control-Allow-Headers' => 'Content-Type',
        'Access-Control-Max-Age' => '86400',
    ]);
})->name('mcp.server-card.options');

Route::options('/mcp', function () {
    return response('', 204, [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'POST, GET, OPTIONS',
        'Access-Control-Allow-Headers' => 'Content-Type, MCP-Protocol-Version, Accept',
        'Access-Control-Max-Age' => '86400',
    ]);
})->name('mcp.options');

Route::livewire('/', 'pages::⚡home')
    ->middleware(\App\Http\Middleware\AgentContentNegotiation::class)
    ->name('home');

Route::livewire('/about', 'pages::about')
    ->name('about');

Route::livewire('/contact', 'pages::⚡contact')
    ->name('contact');

Route::livewire('/privacy-policy', 'pages::⚡privacy-policy')
    ->name('privacy-policy');

Route::livewire('/terms', 'pages::⚡terms')
    ->name('terms');

Route::livewire('/tools', 'pages::⚡tools')
    ->name('tools');

Route::livewire('/tools/category/{slug}', 'pages::⚡category')
    ->name('tools.category');

Route::livewire('/tools/{slug}', 'pages::tools.⚡tool')
    ->name('tools.tool');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/dashboard', 'dashboard')
        ->name('dashboard');
});

require __DIR__ . '/settings.php';