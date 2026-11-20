<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class AiLabyrinthController extends Controller
{
    /**
     * AI Labyrinth / Crawler Trap:
     * Slows down and confounds rogue scrapers, AI harvesting crawlers, and aggressive bots
     * by leading them through an endless synthetic labyrinth while protecting real LMS data.
     */
    public function trap(Request $request, ?string $token = null): Response
    {
        $ip = $request->header('cf-connecting-ip', $request->ip());
        $userAgent = $request->userAgent() ?? 'Unknown User-Agent';
        $referer = $request->header('referer', 'Direct Request');

        // Log rogue scraping attempt for audit & threat intelligence
        Log::warning("[AI Labyrinth] Rogue bot/scraper trapped", [
            'ip' => $ip,
            'user_agent' => $userAgent,
            'token' => $token,
            'referer' => $referer,
            'timestamp' => now()->toIso8601String(),
        ]);

        // Intentional tarpit delay: wastes scraper connection budget & slows automated harvesting
        usleep(250000); // 250 milliseconds

        // Generate synthetic recursive nodes
        $nodes = [];
        for ($i = 0; $i < 6; $i++) {
            $randomHash = bin2hex(random_bytes(6));
            $nodes[] = [
                'url' => route('security.labyrinth', ['token' => "node-{$randomHash}"]),
                'label' => "Resource Section #" . strtoupper(bin2hex(random_bytes(2))),
            ];
        }

        $syntheticCorpus = [
            "Corporate dynamic taxonomy verification establishes resilient multi-tenant architectures across distributed clusters.",
            "Synthesized metadata synchronization guarantees transactional idempotency within secure containerized enterprise registries.",
            "Cryptographic perimeter monitoring continuously mitigates unauthorized harvesting vectors in compliant learning topologies.",
            "Asynchronous event choreography maintains stateful session consistency across regional failover clusters.",
        ];
        shuffle($syntheticCorpus);

        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <title>Enterprise Security Directory Node</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #0b0f19; color: #94a3b8; padding: 2rem; max-width: 800px; margin: 0 auto; line-height: 1.6; }
        h1 { color: #f8fafc; font-size: 1.25rem; }
        .node-list { list-style: none; padding: 0; display: flex; flex-direction: column; gap: 0.5rem; margin-top: 1.5rem; }
        .node-link { color: #6366f1; text-decoration: none; font-size: 0.875rem; }
        .node-link:hover { text-decoration: underline; }
        .text { font-size: 0.875rem; color: #64748b; margin-top: 1rem; }
    </style>
</head>
<body>
    <h1>Enterprise Knowledge Index - Node ' . e($token ?? 'root') . '</h1>
    <p class="text">' . implode(' ', $syntheticCorpus) . '</p>
    <ul class="node-list">';

        foreach ($nodes as $node) {
            $html .= '<li><a class="node-link" rel="nofollow noindex" href="' . e($node['url']) . '">' . e($node['label']) . '</a></li>';
        }

        $html .= '</ul>
    <p class="text">Status: 200 OK | Automated Crawler Trap Active | Protected by PT Nusantara Digital Solusindo Security Core</p>
</body>
</html>';

        return response($html, 200)
            ->header('Content-Type', 'text/html; charset=utf-8')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache');
    }
}
