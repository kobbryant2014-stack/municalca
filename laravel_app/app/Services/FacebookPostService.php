<?php

namespace App\Services;

use Illuminate\Support\Collection;

class FacebookPostService
{
    public function __construct(private readonly FacebookFeedService $facebookFeedService)
    {
    }

    public function latest(int $limit = 3): Collection
    {
        return collect($this->facebookFeedService->latestPosts($limit));
    }
}
