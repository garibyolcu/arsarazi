<?php

namespace App\Services;

use App\Models\CurrencyRate;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    // Yahoo Finance v8 — API key gerektirmez
    private const YAHOO_URL = 'https://query1.finance.yahoo.com/v8/finance/chart';

    // Çekilen semboller: USD/TRY, EUR/TRY, Altın Vadeli (troy oz USD)
    private const SYMBOLS = ['USDTRY=X', 'EURTRY=X', 'GC=F'];

    public function getRates(): array
    {
        return Cache::remember('currency_rates', 3600, function () {
            return $this->fetchAndStore();
        });
    }

    public function fetchAndStore(): array
    {
        try {
            $prices = $this->fetchYahooSymbols(self::SYMBOLS);

            $usdTry      = $prices['USDTRY=X'] ?? 0;
            $eurTry      = $prices['EURTRY=X'] ?? 0;
            $goldOzUsd   = $prices['GC=F']     ?? 0;

            // Altın: troy oz → gram, sonra USD → TRY
            $goldGramTry = ($goldOzUsd > 0 && $usdTry > 0)
                ? round(($goldOzUsd / 31.1035) * $usdTry, 2)
                : 0;

            if ($usdTry > 0) {
                CurrencyRate::updateOrCreate(
                    ['rate_date' => today()],
                    [
                        'usd_try'       => $usdTry,
                        'eur_try'       => $eurTry,
                        'gold_gram_try' => $goldGramTry,
                        'all_rates'     => $prices,
                        'fetched_at'    => now(),
                    ]
                );

                return [
                    'usd_try'       => $usdTry,
                    'eur_try'       => $eurTry,
                    'gold_gram_try' => $goldGramTry,
                    'updated_at'    => now()->toIso8601String(),
                    'source'        => 'yahoo_finance',
                ];
            }
        } catch (\Exception $e) {
            Log::error('CurrencyService Yahoo Finance fetch failed', ['error' => $e->getMessage()]);
        }

        return $this->fallback();
    }

    public function convertToAll(float $tryAmount): array
    {
        $rates = $this->getRates();
        return [
            'try'       => $tryAmount,
            'usd'       => $rates['usd_try'] > 0       ? round($tryAmount / $rates['usd_try'], 2)       : 0,
            'eur'       => $rates['eur_try'] > 0       ? round($tryAmount / $rates['eur_try'], 2)       : 0,
            'gold_gram' => $rates['gold_gram_try'] > 0 ? round($tryAmount / $rates['gold_gram_try'], 4) : 0,
        ];
    }

    public function convert(float $amount, string $from, string $to, ?string $date = null): float
    {
        if ($from === $to) return $amount;
        $rates   = $date ? $this->getRatesForDate($date) : $this->getRates();
        $tryAmt  = $this->toTry($amount, $from, $rates);
        return $this->fromTry($tryAmt, $to, $rates);
    }

    public function snapshot(): array
    {
        return $this->getRates();
    }

    // ─── Private ────────────────────────────────────────────────

    private function fetchYahooSymbols(array $symbols): array
    {
        $prices = [];

        foreach ($symbols as $symbol) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; ArsaRazi/1.0)',
                    'Accept'     => 'application/json',
                ])->timeout(8)->get(self::YAHOO_URL . '/' . urlencode($symbol), [
                    'interval' => '1d',
                    'range'    => '1d',
                ]);

                if ($response->ok()) {
                    $price = $response->json('chart.result.0.meta.regularMarketPrice');
                    if ($price && $price > 0) {
                        $prices[$symbol] = (float) $price;
                    }
                }
            } catch (\Exception $e) {
                Log::warning("Yahoo Finance sembol çekme hatası: {$symbol}", ['error' => $e->getMessage()]);
            }
        }

        return $prices;
    }

    private function fallback(): array
    {
        $stored = CurrencyRate::latest('rate_date')->first();
        if ($stored) {
            return [
                'usd_try'       => (float) $stored->usd_try,
                'eur_try'       => (float) $stored->eur_try,
                'gold_gram_try' => (float) $stored->gold_gram_try,
                'updated_at'    => $stored->fetched_at?->toIso8601String(),
                'source'        => 'db_cache',
            ];
        }
        return ['usd_try' => 0, 'eur_try' => 0, 'gold_gram_try' => 0, 'updated_at' => null, 'source' => 'none'];
    }

    private function getRatesForDate(string $date): array
    {
        $stored = CurrencyRate::where('rate_date', $date)->first();
        if ($stored) {
            return [
                'usd_try'       => (float) $stored->usd_try,
                'eur_try'       => (float) $stored->eur_try,
                'gold_gram_try' => (float) $stored->gold_gram_try,
            ];
        }
        return $this->getRates();
    }

    private function toTry(float $amount, string $currency, array $rates): float
    {
        return match ($currency) {
            'TRY'  => $amount,
            'USD'  => $amount * ($rates['usd_try'] ?? 0),
            'EUR'  => $amount * ($rates['eur_try'] ?? 0),
            'GOLD' => $amount * ($rates['gold_gram_try'] ?? 0),
            default => $amount,
        };
    }

    private function fromTry(float $tryAmount, string $currency, array $rates): float
    {
        return match ($currency) {
            'TRY'  => $tryAmount,
            'USD'  => $rates['usd_try'] > 0       ? round($tryAmount / $rates['usd_try'], 2)       : 0,
            'EUR'  => $rates['eur_try'] > 0       ? round($tryAmount / $rates['eur_try'], 2)       : 0,
            'GOLD' => $rates['gold_gram_try'] > 0 ? round($tryAmount / $rates['gold_gram_try'], 4) : 0,
            default => $tryAmount,
        };
    }
}
