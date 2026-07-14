<?php

namespace App\Services\Tupa;

use App\Models\PublicOffice;
use App\Models\TupaService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class TupaServiceSearchService
{
    public function publicOffices(int $limit = 8): Collection
    {
        return PublicOffice::query()
            ->where('is_active', true)
            ->where('public_attention', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    public function servicesByOffice(PublicOffice $office, int $limit = 8): Collection
    {
        return $office->tupaServices()
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    public function hasMoreServices(PublicOffice $office, int $limit = 8): bool
    {
        return $office->tupaServices()->where('status', 'active')->count() > $limit;
    }

    public function findOfficeByQuery(string $query): ?array
    {
        $normalizedQuery = $this->normalize($query);
        $queryWords = $this->words($normalizedQuery);

        return PublicOffice::query()
            ->where('is_active', true)
            ->where('public_attention', true)
            ->get()
            ->map(function (PublicOffice $office) use ($normalizedQuery, $queryWords) {
                $haystack = $this->normalize($office->name.' '.$office->slug.' '.$office->description);
                $score = 0;

                if (str_contains($normalizedQuery, $this->normalize($office->name))) {
                    $score += 75;
                }

                foreach ($queryWords as $word) {
                    if (str_contains($haystack, $word)) {
                        $score += 12;
                    }
                }

                return ['office' => $office, 'score' => $score];
            })
            ->filter(fn (array $result) => $result['score'] > 0)
            ->sortByDesc('score')
            ->first();
    }

    public function findServicesByIntent(string $query, int $limit = 5): Collection
    {
        $normalizedQuery = $this->normalize($query);
        $queryWords = $this->words($normalizedQuery);
        $candidateTerms = collect([$normalizedQuery, ...$queryWords])
            ->filter(fn (string $term) => mb_strlen($term) >= 3)
            ->unique()
            ->take(8)
            ->values();

        return TupaService::query()
            ->with('publicOffice')
            ->where('status', 'active')
            ->when($candidateTerms->isNotEmpty(), function ($query) use ($candidateTerms) {
                $query->where(function ($candidateQuery) use ($candidateTerms) {
                    foreach ($candidateTerms as $term) {
                        $pattern = '%'.addcslashes($term, '%_\\').'%';
                        $candidateQuery
                            ->orWhere('name', 'like', $pattern)
                            ->orWhere('summary', 'like', $pattern)
                            ->orWhere('keywords', 'like', $pattern)
                            ->orWhere('responsible_office', 'like', $pattern);
                    }
                });
            })
            ->limit(100)
            ->get()
            ->map(function (TupaService $service) use ($normalizedQuery, $queryWords) {
                $serviceName = $this->normalize($service->name);
                $officeName = $this->normalize($service->publicOffice?->name ?? '');
                $keywords = $this->normalize(implode(' ', $service->keywords ?? []));
                $summary = $this->normalize($service->summary ?? '');
                $haystack = trim($serviceName.' '.$officeName.' '.$keywords.' '.$summary);
                $score = 0;

                if ($normalizedQuery !== '' && str_contains($normalizedQuery, $serviceName)) {
                    $score += 95;
                }

                if ($serviceName !== '' && str_contains($serviceName, $normalizedQuery)) {
                    $score += 80;
                }

                foreach ($service->keywords ?? [] as $keyword) {
                    $normalizedKeyword = $this->normalize($keyword);

                    if ($normalizedKeyword !== '' && (
                        str_contains($normalizedQuery, $normalizedKeyword)
                        || str_contains($normalizedKeyword, $normalizedQuery)
                    )) {
                        $score += 70;
                    }
                }

                foreach ($queryWords as $word) {
                    if (str_contains($serviceName, $word)) {
                        $score += 28;
                    }

                    if (str_contains($keywords, $word)) {
                        $score += 26;
                    }

                    if (str_contains($officeName, $word)) {
                        $score += 12;
                    }

                    if (str_contains($summary, $word)) {
                        $score += 8;
                    }
                }

                if (
                    str_contains($serviceName, 'duplicado')
                    && ! str_contains($normalizedQuery, 'duplicado')
                    && ! str_contains($normalizedQuery, 'copia')
                    && ! str_contains($normalizedQuery, 'perdi')
                    && ! str_contains($normalizedQuery, 'perdida')
                    && ! str_contains($normalizedQuery, 'deterioro')
                ) {
                    $score -= 24;
                }

                $service->search_score = $score;

                return $service;
            })
            ->filter(fn (TupaService $service) => $service->search_score > 0)
            ->sortByDesc('search_score')
            ->take($limit)
            ->values();
    }

    public function summarizeService(TupaService $service): array
    {
        return [
            'id' => $service->id,
            'name' => $service->name,
            'summary' => $service->summary,
            'procedure_number' => $service->procedure_number,
            'term_days' => $service->term_days,
            'fee_amount' => $service->fee_amount,
            'channel_summary' => $service->channel_summary,
            'requires_normative_validation' => $service->requires_normative_validation,
        ];
    }

    public function summarizeOffice(PublicOffice $office): array
    {
        return [
            'id' => $office->id,
            'name' => $office->name,
            'slug' => $office->slug,
        ];
    }

    public function confidenceFromScore(int|float $score): float
    {
        if ($score <= 0) {
            return 0;
        }

        return min(0.98, round($score / 90, 2));
    }

    public function normalize(string $value): string
    {
        return trim(preg_replace('/\s+/', ' ', Str::lower(Str::ascii($value))));
    }

    private function words(string $value): array
    {
        return collect(explode(' ', $value))
            ->map(fn (string $word) => trim($word))
            ->filter(fn (string $word) => mb_strlen($word) >= 3)
            ->reject(fn (string $word) => in_array($word, [
                'quiero',
                'para',
                'como',
                'hacer',
                'tramite',
                'servicio',
                'municipal',
                'municipalidad',
                'necesito',
                'deseo',
                'ver',
                'hay',
                'los',
                'las',
                'una',
                'uno',
                'del',
                'con',
                'por',
            ], true))
            ->values()
            ->all();
    }
}
