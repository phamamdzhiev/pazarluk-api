<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdRequest;
use App\Http\Resources\AdResource;
use App\Models\Ad;
use App\Services\AdService;
use Illuminate\Http\Request;
use \Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

class AdController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct(
        private AdService $adService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = $request->only(['title', 'sort', 'direction']);
        $ads = $this->adService->list($data);

        return AdResource::collection($ads);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdRequest $request)
    {
        $ad = $this->adService->createAd(
            $request->user(),
            $request->validated()
        );

        return new AdResource($ad);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ad $ad): AdResource
    {
        $ad = $this->adService->getAd($ad);
        return new AdResource($ad);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdRequest $request, Ad $ad): AdResource
    {
        $this->authorize('update', $ad);

        $ad = $this->adService->updateAd($ad, $request->validated());

        return new AdResource($ad);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ad $ad): JsonResponse
    {
        $this->authorize('delete', $ad);

        $this->adService->deleteAd($ad);

        return response()->json([
            'message' => 'Ad deleted successfully'
        ]);
    }
}
