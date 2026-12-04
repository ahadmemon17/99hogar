<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyValuationController extends Controller
{
    private const AHMEDABAD_CITY_ID = 125;

    public function details(Request $request)
    {
        $data = $request->validate([
            'area_id' => 'required|integer',
        ]);

        $area = Area::where('city_id', self::AHMEDABAD_CITY_ID)
            ->findOrFail($data['area_id']);

        return view('front.property-valuation-details', compact('area'));
    }

    public function calculate(Request $request)
    {
        $data = $request->validate([
            'area_id' => 'required|integer',
            'property_type' => 'required|in:flat,house_villa,builder_floor',
            'bedrooms' => 'required|integer|between:1,6',
            'super_built_up_area' => 'required|numeric|min:100|max:1000000',
            'area_unit' => 'required|in:sq_ft,sq_m,sq_yd',
            'plot_area' => 'nullable|numeric|min:1|max:1000000',
            'plot_area_unit' => 'nullable|in:sq_ft,sq_m,sq_yd',
            'floor' => 'nullable|string|max:20',
            'total_floors' => 'nullable|integer|min:0|max:200',
            'open_parking' => 'nullable|integer|min:0|max:20',
            'covered_parking' => 'nullable|integer|min:0|max:20',
            'construction_age' => 'nullable|in:new,under_5,5_10,10_15,15_20,over_20',
            'corner_plot' => 'nullable|in:yes,no',
            'interiors_age' => 'nullable|in:under_1,1_3,3_5,5_10,over_10',
            'purchase_price' => 'nullable|numeric|min:0|max:10000000000',
            'terrace_garden' => 'nullable|in:yes,no',
            'facing' => 'nullable|in:North,East,South,West',
            'overlooking' => 'nullable|in:Garden,Main Road',
            'possession_status' => 'nullable|in:Under Construction,Ready to Move,Ongoing',
            'bathrooms' => 'nullable|integer|in:0,1,2,3,4,5,6',
            'furnishing_status' => 'nullable|in:1,2,3',
        ]);

        $area = Area::where('city_id', self::AHMEDABAD_CITY_ID)
            ->findOrFail($data['area_id']);

        $bedroomValues = (int) $data['bedrooms'] === 6 ? ['6', '7'] : [(string) $data['bedrooms']];
        $comparables = Property::query()
            ->where('status', 1)
            ->where('deactivated_property', '!=', 1)
            ->where('delete', 0)
            ->where('purpose', 2)
            ->where('area', $area->id)
            ->where(function ($query) use ($bedroomValues) {
                foreach ($bedroomValues as $bedroomValue) {
                    $query->orWhereRaw('FIND_IN_SET(?, bedroomtype) > 0', [$bedroomValue]);
                }
            })
            ->whereNotNull('expectedprice')
            ->whereNotNull('carpetarea')
            ->get(['expectedprice', 'carpetarea', 'carpet_area_type'])
            ->map(function (Property $property): ?float {
                $price = (float) $property->expectedprice;
                $areaInSquareFeet = (float) $property->carpetarea
                    * ((int) $property->carpet_area_type === 2 ? 9 : 1);

                if ($price <= 0 || $areaInSquareFeet <= 0) {
                    return null;
                }

                return $price / $areaInSquareFeet;
            })
            ->filter(fn (?float $pricePerSqft): bool => $pricePerSqft !== null && is_finite($pricePerSqft))
            ->sort()
            ->values();

        $estimate = null;
        $areaInSquareFeet = (float) $data['super_built_up_area']
            * $this->squareFeetConversion($data['area_unit']);
        if ($comparables->isNotEmpty()) {
            $pricePerSqftLow = $comparables->count() >= 4
                ? $this->percentile($comparables, 0.25)
                : $comparables->first();
            $pricePerSqftHigh = $comparables->count() >= 4
                ? $this->percentile($comparables, 0.75)
                : $comparables->last();

            $estimate = [
                'low' => (int) round($pricePerSqftLow * $areaInSquareFeet),
                'high' => (int) round($pricePerSqftHigh * $areaInSquareFeet),
                'comparables' => $comparables->count(),
            ];
        }

        return view('front.property-valuation-result', [
            'area' => $area,
            'bedrooms' => (int) $data['bedrooms'],
            'propertyDetails' => $data,
            'estimate' => $estimate,
        ]);
    }

    private function percentile($values, float $percentile): float
    {
        $position = ($values->count() - 1) * $percentile;
        $lowerIndex = (int) floor($position);
        $upperIndex = (int) ceil($position);
        $lowerValue = (float) $values->get($lowerIndex);
        $upperValue = (float) $values->get($upperIndex);

        return $lowerValue + (($upperValue - $lowerValue) * ($position - $lowerIndex));
    }

    private function squareFeetConversion(string $unit): float
    {
        return [
            'sq_ft' => 1,
            'sq_m' => 10.7639,
            'sq_yd' => 9,
        ][$unit];
    }
}
