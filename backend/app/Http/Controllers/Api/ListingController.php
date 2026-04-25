<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\CurrencyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function __construct(private CurrencyService $currency) {}

    public function index(Request $request): JsonResponse
    {
        $query = Listing::published()
            ->with(['property.province', 'property.district', 'property.neighborhood', 'property.media'])
            ->latest('published_at');

        if ($request->filled('province_id')) {
            $query->whereHas('property', fn ($q) => $q->where('province_id', $request->province_id));
        }
        if ($request->filled('district_id')) {
            $query->whereHas('property', fn ($q) => $q->where('district_id', $request->district_id));
        }
        if ($request->filled('type')) {
            $query->whereHas('property', fn ($q) => $q->where('property_type', $request->type));
        }
        if ($request->filled('min_price')) {
            $query->where('asking_price_try', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('asking_price_try', '<=', $request->max_price);
        }

        $listings = $query->paginate(12);
        $rates = $this->currency->getRates();

        $listings->getCollection()->transform(function ($listing) use ($rates) {
            return $this->formatListing($listing, $rates);
        });

        return response()->json($listings);
    }

    public function show(string $slug): JsonResponse
    {
        $listing = Listing::published()
            ->with(['property.province', 'property.district', 'property.neighborhood', 'property.media', 'property.latestPrice'])
            ->where('slug', $slug)
            ->firstOrFail();

        $listing->increment('view_count');

        $rates = $this->currency->getRates();

        return response()->json($this->formatListing($listing, $rates, detailed: true));
    }

    public function featured(): JsonResponse
    {
        $listings = Listing::published()
            ->where('is_featured', true)
            ->with(['property.province', 'property.district', 'property.media'])
            ->latest('published_at')
            ->take(6)
            ->get();

        $rates = $this->currency->getRates();

        return response()->json($listings->map(fn ($l) => $this->formatListing($l, $rates)));
    }

    private function formatListing(Listing $listing, array $rates, bool $detailed = false): array
    {
        $property = $listing->property;
        $priceTry = (float) ($listing->asking_price_try ?? 0);

        $data = [
            'id' => $listing->id,
            'title' => $listing->title,
            'slug' => $listing->slug,
            'excerpt' => $listing->excerpt,
            'asking_price_try' => $priceTry,
            'asking_price_usd' => $rates['usd_try'] > 0 ? round($priceTry / $rates['usd_try'], 0) : null,
            'asking_price_eur' => $rates['eur_try'] > 0 ? round($priceTry / $rates['eur_try'], 0) : null,
            'is_featured' => $listing->is_featured,
            'view_count' => $listing->view_count,
            'published_at' => $listing->published_at?->toIso8601String(),
            'featured_image' => $listing->featured_image_path ? asset('storage/' . $listing->featured_image_path) : null,
            'property' => $property ? [
                'ada' => $property->ada,
                'parsel' => $property->parsel,
                'area_m2' => $property->area_m2,
                'type' => $property->property_type,
                'zoning_status' => $property->zoning_status,
                'province' => $property->province?->name,
                'district' => $property->district?->name,
                'neighborhood' => $property->neighborhood?->name,
                'location' => $property->location,
                'media' => $property->media->map(fn ($m) => [
                    'type' => $m->type,
                    'url' => asset('storage/' . $m->path),
                    'thumbnail' => $m->thumbnail_path ? asset('storage/' . $m->thumbnail_path) : null,
                ]),
            ] : null,
        ];

        if ($detailed) {
            $data['description'] = $listing->description;
            $data['property']['parcel_query_url'] = $property?->parcel_query_url;
            $data['property']['zoning_details'] = $property?->zoning_details;
            $data['currency_rates'] = $rates;
        }

        return $data;
    }
}
