<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\HomeStatistic;
use Illuminate\Http\Request;

class HomeStatisticsController extends Controller
{
    public function index(Request $request)
    {
        $query = HomeStatistic::query()->orderBy('sort_order')->orderBy('id');

        if (! $request->user()) {
            $query->where('is_published', true);
        }

        return $query->get();
    }

    public function store(Request $request)
    {
        return response()->json(HomeStatistic::create($this->validated($request)), 201);
    }

    public function update(Request $request, $id)
    {
        $item = HomeStatistic::findOrFail($id);
        $item->update($this->validated($request, false));

        return $item;
    }

    public function destroy($id)
    {
        HomeStatistic::findOrFail($id)->delete();

        return response()->noContent();
    }

    private function validated(Request $request, bool $creating = true)
    {
        return $request->validate([
            'label' => [$creating ? 'required' : 'sometimes', 'string', 'max:150'],
            'value' => [$creating ? 'required' : 'sometimes', 'string', 'max:50'],
            'icon' => 'nullable|string|max:80',
            'sort_order' => 'nullable|integer',
            'is_published' => 'boolean',
        ]);
    }
}
