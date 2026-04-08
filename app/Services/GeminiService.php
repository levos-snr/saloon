<?php
// FILE PATH: app/Services/GeminiService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * GeminiService
 *
 * Text recommendations  → gemini-2.5-flash    (FREE tier ✓)
 * Style inspiration img → Pollinations.AI      (FREE, no API key needed ✓)
 *
 * NOTE on Gemini image models:
 *   gemini-2.5-flash-image and gemini-3.1-flash-image both have limit:0
 *   on the free tier — they require a paid Google AI plan.
 *   Pollinations.AI is used as a free alternative for visual output.
 */
class GeminiService
{
    private string $apiKey;
    private string $textModel;
    private int    $timeout;
    private int    $retries;
    private int    $retryDelayMs;

    private const TEXT_MODEL        = 'gemini-2.5-flash';
    private const API_BASE          = 'https://generativelanguage.googleapis.com/v1beta/models';
    private const POLLINATIONS_BASE = 'https://image.pollinations.ai/prompt';

    public function __construct()
    {
        $this->apiKey       = config('services.gemini.api_key', '');
        $this->textModel    = config('services.gemini.model', self::TEXT_MODEL);
        $this->timeout      = (int) config('services.gemini.timeout', 60);
        $this->retries      = (int) config('services.gemini.retries', 2);
        $this->retryDelayMs = (int) config('services.gemini.retry_delay_ms', 500);
    }

    // ─────────────────────────────────────────────────────────────────
    // Public API
    // ─────────────────────────────────────────────────────────────────

    public function generateConsultationInsight(string $prompt): string
    {
        return $this->callTextModel([['text' => $prompt]]);
    }

    /**
     * Full AR package.
     *
     * Returns:
     *   [
     *     'insight'         => string,       // full recommendation text
     *     'banner_svg'      => string,       // SVG card (always built as fallback)
     *     'result_image'    => string|null,  // raw image bytes
     *     'result_mime'     => string,       // 'image/jpeg' or 'image/png'
     *     'image_generated' => bool,
     *     'image_source'    => string,       // 'pollinations' or 'svg'
     *   ]
     */
    public function generateArPackage(
        string  $prompt,
        ?string $imagePath    = null,
        ?string $refImagePath = null
    ): array {
        // ── Step 1: Text recommendations via gemini-2.5-flash (FREE) ─
        $insight   = '';
        $keywords  = ['Natural', 'Elegant', 'Modern', 'Professional'];
        $styleDesc = $prompt;

        try {
            $raw     = $this->callTextModelForAr($prompt, $imagePath, $refImagePath);
            $parsed  = $this->parseArResponse($raw);
            $insight   = $parsed['insight'];
            $keywords  = $parsed['keywords'];
            $styleDesc = $parsed['style_desc'] ?? $prompt;
        } catch (\Throwable $e) {
            Log::warning('Gemini text insight failed', ['error' => $e->getMessage()]);
            $insight = 'AI style recommendation temporarily unavailable. Please retry.';
        }

        // ── Step 2: Style inspiration image via Pollinations.AI (FREE) ─
        $imageResult    = null;
        $resultMime     = 'image/jpeg';
        $imageGenerated = false;
        $imageSource    = 'svg';

        try {
            [$imageResult, $resultMime] = $this->generatePollinationsImage($styleDesc, $keywords);
            $imageGenerated = ($imageResult !== null && strlen($imageResult) > 10000);
            $imageSource    = $imageGenerated ? 'pollinations' : 'svg';
        } catch (\Throwable $e) {
            Log::warning('Pollinations image failed, using SVG', ['error' => $e->getMessage()]);
        }

        return [
            'insight'         => $insight,
            'banner_svg'      => $this->buildBannerSvg($insight, $keywords),
            'result_image'    => $imageResult,
            'result_mime'     => $resultMime,
            'image_generated' => $imageGenerated,
            'image_source'    => $imageSource,
        ];
    }

    // ─────────────────────────────────────────────────────────────────
    // Pollinations.AI — FREE image generation, no key required
    // ─────────────────────────────────────────────────────────────────

    /**
     * Calls Pollinations.AI to generate a photorealistic salon portrait
     * showing the requested hairstyle/colour as an inspiration reference.
     *
     * @return array{0: string, 1: string}  [bytes, mimeType]
     */
    private function generatePollinationsImage(string $styleDesc, array $keywords): array
    {
        $kwStr = implode(', ', array_slice($keywords, 0, 4));

        $imagePrompt = sprintf(
            'Professional salon photography, photorealistic portrait, '
            . 'beautiful hairstyle transformation, %s, %s, '
            . 'studio lighting, high quality, sharp focus, '
            . 'fashion magazine portrait, 85mm lens bokeh background, '
            . 'salon after photo',
            $styleDesc,
            $kwStr
        );

        $encodedPrompt = rawurlencode($imagePrompt);
        $seed = rand(1, 99999);

        // flux model gives best photorealistic results on Pollinations
        $url = sprintf(
            '%s/%s?width=768&height=768&nologo=true&model=flux&enhance=true&seed=%d',
            self::POLLINATIONS_BASE,
            $encodedPrompt,
            $seed
        );

        Log::info('Calling Pollinations.AI', [
            'prompt_preview' => substr($imagePrompt, 0, 100),
        ]);

        $response = Http::timeout(50)
            ->withHeaders([
                'User-Agent' => 'SalonAR/1.0',
                'Accept'     => 'image/jpeg,image/png,image/*',
            ])
            ->get($url);

        if ($response->successful()) {
            $body = $response->body();
            $ct   = $response->header('Content-Type') ?? 'image/jpeg';
            $mime = str_contains($ct, 'png') ? 'image/png' : 'image/jpeg';

            if (strlen($body) > 10000) {
                Log::info('Pollinations.AI success', ['bytes' => strlen($body)]);
                return [$body, $mime];
            }

            Log::warning('Pollinations returned tiny body', ['bytes' => strlen($body)]);
        } else {
            Log::warning('Pollinations HTTP error', ['status' => $response->status()]);
        }

        throw new \RuntimeException('Pollinations.AI did not return a valid image.');
    }

    // ─────────────────────────────────────────────────────────────────
    // Text model (gemini-2.5-flash — FREE)
    // ─────────────────────────────────────────────────────────────────

    private function callTextModelForAr(
        string  $prompt,
        ?string $imagePath    = null,
        ?string $refImagePath = null
    ): string {
        $parts = [];

        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            $parts[] = $this->imagePartFromPath($imagePath);
            $parts[] = ['text' => 'This is the customer\'s current hair photo.'];
        }

        if ($refImagePath && Storage::disk('public')->exists($refImagePath)) {
            $parts[] = $this->imagePartFromPath($refImagePath);
            $parts[] = ['text' => 'This is the inspiration/reference style the customer wants.'];
        }

        $parts[] = ['text' => $this->buildArTextPrompt($prompt)];

        return $this->callTextModel($parts);
    }

    private function buildArTextPrompt(string $customerPrompt): string
    {
        return <<<PROMPT
You are a professional salon stylist providing a thorough virtual consultation.

Customer's request: "{$customerPrompt}"

Analyse the customer's current hair (colour, length, texture, condition) from the photo if provided, then give specific, actionable advice.

Respond with EXACTLY this format — no extra text before or after:

STYLE_DESCRIPTION: [One sentence describing the TARGET hairstyle for photo generation, e.g. "warm honey blonde balayage with beachy waves, shoulder length, soft layers"]

INSIGHT:
• [Current hair assessment: specific observations about colour, condition, length, texture]
• [Recommended technique: exact method or treatment needed to achieve the goal]
• [Colour or product details: developer volume, tones, specific brands if relevant]
• [Timeline: how long the appointment takes, whether multiple visits are needed]
• [Expected result: what the customer will look like and feel after the service]
• [Aftercare: specific products and routine to maintain the new style at home]
• [Professional tip: honest caution, alternative options, or important advice]

STYLE_KEYWORDS: keyword1, keyword2, keyword3, keyword4, keyword5

Each bullet must be a complete sentence of at least 20 words. Be specific and professional.
PROMPT;
    }

    public function callTextModel(array $parts): string
    {
        if (empty($this->apiKey)) {
            throw new \RuntimeException(
                'Gemini API key not configured. Set GEMINI_API_KEY in your .env file.'
            );
        }

        $url = sprintf('%s/%s:generateContent', self::API_BASE, $this->textModel);

        $payload = [
            'contents' => [
                ['role' => 'user', 'parts' => $parts],
            ],
            'generationConfig' => [
                'temperature'     => 0.70,
                'maxOutputTokens' => 1500,
                'topP'            => 0.9,
            ],
            'safetySettings' => [
                ['category' => 'HARM_CATEGORY_HARASSMENT',        'threshold' => 'BLOCK_ONLY_HIGH'],
                ['category' => 'HARM_CATEGORY_HATE_SPEECH',       'threshold' => 'BLOCK_ONLY_HIGH'],
                ['category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT', 'threshold' => 'BLOCK_ONLY_HIGH'],
                ['category' => 'HARM_CATEGORY_DANGEROUS_CONTENT', 'threshold' => 'BLOCK_ONLY_HIGH'],
            ],
        ];

        $lastError = null;

        for ($attempt = 0; $attempt <= $this->retries; $attempt++) {
            try {
                $response = Http::timeout($this->timeout)
                    ->withHeaders([
                        'x-goog-api-key' => $this->apiKey,
                        'Content-Type'   => 'application/json',
                    ])
                    ->post($url, $payload);

                if ($response->successful()) {
                    $text = $response->json('candidates.0.content.parts.0.text', '');
                    if ($text !== '' && $text !== null) {
                        return $text;
                    }
                    $finishReason = $response->json('candidates.0.finishReason', 'UNKNOWN');
                    throw new \RuntimeException("Gemini returned empty text ({$finishReason}).");
                }

                $status = $response->status();
                if ($status === 429 && $attempt < $this->retries) {
                    $delay = $this->retryDelayMs * 1000 * (2 ** $attempt);
                    Log::info("Gemini 429, retrying in " . ($delay / 1000) . "ms");
                    usleep($delay);
                    continue;
                }

                $errMsg = $response->json('error.message') ?? $response->body();
                throw new \RuntimeException("Gemini API error {$status}: {$errMsg}");

            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                $lastError = $e;
                if ($attempt < $this->retries) {
                    usleep($this->retryDelayMs * 1000);
                    continue;
                }
            }
            break;
        }

        throw new \RuntimeException(
            'Unable to reach Gemini. ' . ($lastError ? $lastError->getMessage() : 'Retry shortly.')
        );
    }

    // ─────────────────────────────────────────────────────────────────
    // Parsing
    // ─────────────────────────────────────────────────────────────────

    private function parseArResponse(string $raw): array
    {
        $insight   = $raw;
        $keywords  = ['Natural', 'Elegant', 'Modern', 'Professional'];
        $styleDesc = '';

        if (preg_match('/STYLE_DESCRIPTION:\s*(.+?)(?:\n|(?=INSIGHT:))/si', $raw, $m)) {
            $styleDesc = trim($m[1]);
        }

        if (preg_match('/INSIGHT:\s*(.*?)(?=STYLE_KEYWORDS:|$)/si', $raw, $m)) {
            $insight = trim($m[1]);
        }

        if (preg_match('/STYLE_KEYWORDS:\s*(.+)/i', $raw, $m)) {
            $kws = array_filter(array_map('trim', explode(',', $m[1])));
            if (count($kws) > 0) {
                $keywords = array_slice($kws, 0, 5);
            }
        }

        return [
            'insight'    => $insight,
            'keywords'   => $keywords,
            'style_desc' => $styleDesc ?: $insight,
        ];
    }

    // ─────────────────────────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────────────────────────

    private function imagePartFromPath(string $path): array
    {
        return [
            'inline_data' => [
                'mime_type' => $this->mimeFromPath($path),
                'data'      => base64_encode(Storage::disk('public')->get($path)),
            ],
        ];
    }

    private function mimeFromPath(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'webp' => 'image/webp',
            'gif'  => 'image/gif',
            default => 'image/jpeg',
        };
    }

    // ─────────────────────────────────────────────────────────────────
    // SVG Fallback Banner
    // ─────────────────────────────────────────────────────────────────

    public function buildBannerSvg(string $insight, array $keywords): string
    {
        $rawLines = preg_split('/\r?\n/', $insight);
        $bullets  = [];

        foreach ($rawLines as $line) {
            $line = trim(preg_replace('/^[\-\*•·]\s*/', '', trim($line)));
            if ($line !== '') {
                $bullets[] = $this->wrapText(
                    htmlspecialchars($line, ENT_XML1 | ENT_QUOTES, 'UTF-8'),
                    68
                );
            }
        }

        $bullets  = array_slice($bullets, 0, 7);
        $kwText   = htmlspecialchars(
            implode('  ·  ', array_slice($keywords, 0, 5)),
            ENT_XML1 | ENT_QUOTES, 'UTF-8'
        );

        $lineH        = 20;
        $currentY     = 215;
        $bulletSvg    = '';

        foreach ($bullets as $lines) {
            $bulletSvg .= sprintf('<circle cx="36" cy="%d" r="3.5" fill="#d97706"/>', $currentY - 5);
            foreach ($lines as $line) {
                $bulletSvg .= sprintf(
                    '<text x="52" y="%d" font-family="Georgia,serif" font-size="13" fill="#44403c">%s</text>',
                    $currentY, $line
                );
                $currentY += $lineH;
            }
            $currentY += 10;
        }

        $svgH    = max(380, $currentY + 65);
        $divY    = $svgH - 48;
        $swY     = $svgH - 30;
        $footY   = $svgH - 10;
        $swSvg   = '';
        $swX     = 32;

        foreach (['#78350f','#92400e','#b45309','#d97706','#f59e0b','#fcd34d'] as $c) {
            $swSvg .= sprintf('<rect x="%d" y="%d" width="22" height="10" rx="3" fill="%s"/>', $swX, $swY, $c);
            $swX += 28;
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 680 {$svgH}" width="680" height="{$svgH}" role="img">
  <defs><linearGradient id="cg" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#fffbeb"/><stop offset="100%" stop-color="#fef3c7"/></linearGradient></defs>
  <rect width="680" height="{$svgH}" rx="16" fill="url(#cg)"/>
  <rect width="680" height="9" fill="#b45309"/>
  <text x="32" y="56" font-family="Georgia,serif" font-size="26" font-weight="bold" fill="#78350f">AR Style Consultation</text>
  <text x="32" y="78" font-family="Arial,sans-serif" font-size="11.5" fill="#92400e" letter-spacing="1.3">{$kwText}</text>
  <line x1="32" y1="96" x2="648" y2="96" stroke="#d97706" stroke-width="1" opacity="0.3"/>
  <text x="32" y="126" font-family="Georgia,serif" font-size="16" font-weight="bold" fill="#44403c">Personalised Style Recommendations</text>
  <rect x="32" y="136" width="52" height="3" rx="2" fill="#d97706"/>
  <text x="32" y="163" font-family="Arial,sans-serif" font-size="12.5" fill="#78716c">Based on your photo and service goal:</text>
  <line x1="32" y1="180" x2="648" y2="180" stroke="#e7e5e4" stroke-width="1"/>
  {$bulletSvg}
  <line x1="32" y1="{$divY}" x2="648" y2="{$divY}" stroke="#e7e5e4" stroke-width="1"/>
  {$swSvg}
  <text x="{$swX}" y="{$footY}" font-family="Arial,sans-serif" font-size="10.5" fill="#a8a29e">Gemini AI recommendations · Style image by Pollinations.AI</text>
</svg>
SVG;
    }

    private function wrapText(string $text, int $max): array
    {
        if (mb_strlen($text) <= $max) return [$text];
        $words = explode(' ', $text);
        $lines = []; $cur = '';
        foreach ($words as $w) {
            $t = $cur === '' ? $w : "$cur $w";
            if (mb_strlen($t) > $max) { if ($cur !== '') $lines[] = $cur; $cur = $w; }
            else $cur = $t;
        }
        if ($cur !== '') $lines[] = $cur;
        return $lines ?: [$text];
    }
}
