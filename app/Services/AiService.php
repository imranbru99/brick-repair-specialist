<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    protected array $faq = [
        'tuckpointing mortar joints' => 'Tuckpointing removes deteriorated mortar and packs fresh mortar matched to your brick color and joint profile. Keycourse uses lime-aware mixes for historic Philadelphia facades so joints flex with seasonal movement instead of cracking hard Portland-only patches.',
        'chimney rebuild repair' => 'We rebuild damaged chimney stacks, re-flash roof intersections, replace cracked crowns, and install chimney caps. Soft brick and freeze-thaw spalling are common on Philly row homes—we stabilize the structure before cosmetic matching.',
        'cost price estimate' => 'Typical Keycourse projects range from $1,800–$6,500 for focused tuckpointing elevations, $4,500–$18,000 for chimney rebuilds, and $8,000–$40,000+ for multi-story facade restoration. Pricing depends on access (scaffolding vs lifts), brick matching, and mortar analysis.',
        'spalling brick replace' => 'Spalling happens when water freezes inside soft brick faces. We replace damaged units with matching salvaged or custom brick, correct the moisture path, and re-point surrounding joints so the repair does not reappear next winter.',
        'historic matching color' => 'We sample existing mortar for color, texture, and hardness, then blend pigmented lime/Portland mixes. Brick matching uses local salvage yards and specialty manufacturers for Philadelphia common, Flemish bond, and pressed face brick.',
        'process steps' => 'Our process: 1) On-site masonry assessment & photos, 2) Mortar/brick matching samples, 3) Permit & scaffolding plan if needed, 4) Grind-out, rebuild, and tuckpoint, 5) Cleanup & waterproof detailing, 6) Warranty walkthrough.',
        'permits scaffolding' => 'We coordinate Philadelphia L&I permits when structural chimney or facade work requires them, and we plan sidewalk scaffolding or boom access for row-home streets with tight alley clearance.',
        'contact book' => 'Call or text Keycourse Brick Restoration at (215) 555-0147, email hello@keycoursebrick.com, or use the contact form. Serving Philadelphia, South Philly, Center City, Chestnut Hill, Main Line, and nearby suburbs.',
        'admin login' => 'Staff access the ERP at /admin. Contact your manager if you need credentials reset—never share passwords in chat.',
        'inventory mortar brick' => 'We stock Type N and lime-blend mortars, pointing tools, flashing, chimney caps, and common salvaged brick lots. Low-stock SKUs appear on the Inventory screen in admin.',
        'warranty maintenance' => 'Keycourse includes a 3-year workmanship warranty on tuckpointing and chimney rebuilds. Annual visual checks after freeze-thaw season help catch early joint washout before water reaches the wythe.',
        'facade restoration' => 'Facade restoration combines selective brick replacement, full-elevation tuckpointing, lintel repair, and sealing details at sills and parapets. We prioritize structural soundness, then aesthetic match for historic streetscapes.',
    ];

    public function chat(string $question, ?string $sessionId = null): array
    {
        $answer = null;
        $source = 'faq';

        if ($key = config('services.openai.key')) {
            try {
                $answer = $this->callOpenAi($question, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $answer = null;
            }
        }

        if (! $answer && ($gemini = config('services.gemini.key'))) {
            try {
                $answer = $this->callGemini($question, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $answer = null;
            }
        }

        if (! $answer) {
            $answer = $this->faqAnswer($question);
            $source = 'faq';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'question' => $question,
            'answer' => $answer,
            'source' => $source,
        ]);

        return ['answer' => $answer, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $system = match ($type) {
            'blog' => 'Write an SEO blog post for Keycourse Brick Restoration about brick repair and tuckpointing. Use clear headings and practical tips.',
            'description' => 'Write a compelling service description for Keycourse Brick Restoration.',
            'suggestion' => 'Suggest operational automations for a US brick repair / masonry restoration SME ERP.',
            'troubleshoot' => 'Help a Keycourse admin troubleshoot a masonry job operations issue.',
            default => 'You are a helpful assistant for Keycourse Brick Restoration.',
        };

        if ($key = config('services.openai.key')) {
            try {
                return $this->callOpenAi($prompt, $key, $system);
            } catch (\Throwable) {
                // fall through
            }
        }

        return $this->demoGenerate($type, $prompt);
    }

    protected function faqAnswer(string $question): string
    {
        $q = Str::lower($question);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $keys => $answer) {
            $score = 0;
            foreach (explode(' ', $keys) as $word) {
                if (str_contains($q, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $answer;
            }
        }

        return $best ?? 'Thanks for reaching out to Keycourse Brick Restoration! We specialize in tuckpointing, chimney rebuilds, and facade repair across Philadelphia. Call (215) 555-0147 or leave details on our contact form for a masonry assessment.';
    }

    protected function demoGenerate(string $type, string $prompt): string
    {
        return match ($type) {
            'blog' => "# Brick Repair Guide for {$prompt}\n\nPhiladelphia’s brick row homes face freeze-thaw cycles that wash out mortar and spall soft face brick. At Keycourse Brick Restoration we assess moisture paths, match historic mortar hardness, and rebuild chimneys and facades so repairs survive Mid-Atlantic winters.\n\nKey takeaways: grind joints to proper depth, avoid overly hard Portland-only patches on soft brick, match color and texture samples on-site, and schedule work before peak storm season.",
            'description' => "Keycourse Brick Restoration delivers historic tuckpointing, chimney rebuilds, and facade repairs across the Philadelphia metro. Ideal for homeowners and property managers who need mortar matched to original craft—not a one-mix-fits-all patch. Prompt focus: {$prompt}",
            'suggestion' => "Automation ideas for Keycourse ERP:\n1. Auto-create masonry assessment appointments when a contact form mentions 'tuckpoint', 'chimney', or 'spalling'.\n2. Low-stock alerts when Type N mortar or chimney caps drop below reorder points.\n3. Invoice drafts generated when a job moves to 'completed'.\n4. WhatsApp follow-up 48 hours after assessment visits.\n5. AI draft blog posts from completed facade photo tags.\nContext: {$prompt}",
            'troubleshoot' => "Troubleshooting guide for: {$prompt}\n\n1. Confirm the job status and assigned lead mason in Jobs.\n2. Check appointment conflicts on the calendar (assessment vs scaffold setup vs grind day).\n3. Verify invoice payment status before scheduling final waterproof detailing.\n4. Review inventory for matched brick lots reserved on that job.\n5. If AI chat is offline, FAQ fallback still answers common tuckpointing and chimney questions.",
            default => "Keycourse demo response for: {$prompt}",
        };
    }

    protected function callOpenAi(string $prompt, string $key, ?string $system = null): string
    {
        $system ??= 'You are the helpful AI for Keycourse Brick Restoration, a US brick repair specialist in Philadelphia, PA. Be concise and practical.';

        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', '');
    }

    protected function callGemini(string $prompt, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [[
                    'parts' => [[
                        'text' => "You are Keycourse Brick Restoration AI. Answer helpfully about brick repair, tuckpointing, and chimney work.\n\nUser: {$prompt}",
                    ]],
                ]],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
    }
}
