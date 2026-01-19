<?php

namespace App\Services;

use App\Models\Ad;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdService
{
    public function list(array $filters = []): LengthAwarePaginator
    {
        $query = Ad::with('user')->onlyActive();

        if (isset($filters['title'])) {
            $query->where('title', 'like', '%' . $filters['title'] . '%');
        }

        $sortColumn = $filters['sort'] ?? 'created_at';
        $sortDirection = $filters['direction'] ?? 'desc';

        if (\in_array($sortColumn, ['price', 'created_at'])) {
            $query->orderBy($sortColumn, $sortDirection);
        }

        return $query->paginate(20);
    }

    public function getAd(Ad $ad): Ad
    {
        return $ad->load('user');
    }

    public function createAd(User $user, array $data): Ad
    {
        return $user->ads()->create($data);
    }

    public function updateAd(Ad $ad, array $data): Ad
    {
        $ad->update($data);
        return $ad->fresh();
    }

    public function deleteAd(Ad $ad): bool
    {
        return $ad->delete();
    }
}
