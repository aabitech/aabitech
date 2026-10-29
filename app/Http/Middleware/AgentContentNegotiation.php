<?php

namespace App\Http\Middleware;

use App\Models\Category;
use App\Models\Tool;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgentContentNegotiation
{
    public function handle(Request $request, Closure $next): Response
    {
        $siteUrl = 'https://aabitech.com';
        $markdownUrl = $siteUrl . '/?format=markdown';
        $linkHeader = '<' . $siteUrl . '/llms.txt>; rel="describedby", '
            . '<' . $markdownUrl . '>; rel="alternate"; type="text/markdown"';

        // Only negotiate the homepage; all other pages retain normal behavior.
        if ($request->isMethod('GET') && $request->path() === '/' && $this->wantsMarkdown($request)) {
            $response = response($this->markdownHomepage(), 200, [
                'Content-Type' => 'text/markdown; charset=UTF-8',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'public, max-age=300',
                'Vary' => 'Accept',
                'Link' => $linkHeader,
            ]);

            return $response;
        }

        $response = $next($request);

        if ($request->isMethod('GET') && $request->path() === '/') {
            $response->headers->set('Link', $linkHeader);
            $vary = $response->headers->get('Vary');
            $response->headers->set('Vary', $vary ? $vary . ', Accept' : 'Accept');
        }

        return $response;
    }

    private function wantsMarkdown(Request $request): bool
    {
        $accept = strtolower((string) $request->header('Accept', ''));
        return ($request->query('format') === 'markdown' || str_contains($accept, 'text/markdown'))
            && ! str_contains($accept, 'text/markdown;q=0');
    }

    private function markdownHomepage(): string
    {
        $lines = [
            '# AabiTech',
            '',
            'AabiTech provides free online tools for developers, students, writers, creators, and everyday tasks.',
            '',
            '## Main resources',
            '- Homepage: https://aabitech.com/',
            '- All tools: https://aabitech.com/tools',
            '- About: https://aabitech.com/about',
            '- Contact: https://aabitech.com/contact',
            '- Privacy policy: https://aabitech.com/privacy-policy',
            '- Terms: https://aabitech.com/terms',
            '- Sitemap: https://aabitech.com/sitemap.xml',
            '- LLM guidance: https://aabitech.com/llms.txt',
            '',
            '## Tool categories',
        ];

        try {
            $categories = Category::query()->where('status', true)->orderBy('sort_order')->get(['name', 'slug']);
            foreach ($categories as $category) {
                $lines[] = '- [' . $category->name . '](https://aabitech.com/tools/category/' . $category->slug . ')';
            }

            $lines[] = '';
            $lines[] = '## Featured tools';
            $tools = Tool::query()->where('status', true)->where('is_featured', true)->orderBy('sort_order')->limit(30)->get(['name', 'slug', 'short_description']);
            foreach ($tools as $tool) {
                $description = trim(preg_replace('/\s+/', ' ', strip_tags((string) $tool->short_description)));
                $line = '- [' . $tool->name . '](https://aabitech.com/tools/' . $tool->slug . ')';
                if ($description !== '') { $line .= ': ' . $description; }
                $lines[] = $line;
            }
        } catch (\Throwable) {
            // Markdown discovery should remain available if the database is temporarily unavailable.
            $lines[] = '- Browse all tools: https://aabitech.com/tools';
        }

        $lines[] = '';
        $lines[] = '## Contact';
        $lines[] = 'Email: [iqbal@aabitech.com](mailto:iqbal@aabitech.com)';
        $lines[] = '';
        $lines[] = '## Content usage';
        $lines[] = 'The site permits search indexing. Its robots.txt publishes a Content-Signal preference of `search=yes, ai-train=no`; this is a stated preference, not technical access control.';
        $lines[] = '';

        return implode("\n", $lines);
    }
}
