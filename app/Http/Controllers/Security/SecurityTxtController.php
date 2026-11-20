<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class SecurityTxtController extends Controller
{
    /**
     * Serve RFC 9116 compliant security.txt content.
     */
    public function show(): Response
    {
        $securityEmail = config('app.security_email', 'security@edujalms.com');
        $canonicalUrl = url('/.well-known/security.txt');
        $policyUrl = url('/security-policy');
        $ackUrl = url('/security-acknowledgments');

        $content = implode("\n", [
            "Contact: mailto:{$securityEmail}",
            "Expires: 2027-12-31T23:59:59.000Z",
            "Preferred-Languages: id, en",
            "Canonical: {$canonicalUrl}",
            "Policy: {$policyUrl}",
            "Acknowledgments: {$ackUrl}",
            "Hiring: https://edujalms.com/careers",
            "CSAF: https://edujalms.com/.well-known/csaf/provider-metadata.json",
        ]) . "\n";

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=86400');
    }

    /**
     * Display public Security & Vulnerability Disclosure Policy.
     */
    public function policy()
    {
        return inertia('SecurityPolicy');
    }

    /**
     * Display Security Hall of Fame / Acknowledgments.
     */
    public function acknowledgments()
    {
        return inertia('SecurityAcknowledgments');
    }
}
