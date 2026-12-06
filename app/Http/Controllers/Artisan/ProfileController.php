<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Artisan\UpdateProfileRequest;
use App\Http\Requests\Auth\ArtisanApplicationRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $workshop = $request->user()->workshop()
            ->with(['categories', 'images', 'certificates'])
            ->firstOrFail();

        return view('artisan.profile.edit', [
            'workshop' => $workshop,
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get(),
            'mapBounds' => [
                [ArtisanApplicationRequest::LAT_MIN, ArtisanApplicationRequest::LNG_MIN],
                [ArtisanApplicationRequest::LAT_MAX, ArtisanApplicationRequest::LNG_MAX],
            ],
            'openingTimes' => UpdateProfileRequest::openingTimes(),
            'openingDays' => UpdateProfileRequest::OPENING_DAYS,
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $workshop = $request->user()->workshop()->firstOrFail();
        $data = $request->validated();
        $categoryIds = $data['categories'];
        unset($data['categories'], $data['opening_time'], $data['closing_time'], $data['opening_days']);
        $data['is_open_for_visit'] = $request->boolean('is_open_for_visit');

        $workshop->getConnection()->transaction(function () use ($workshop, $data, $categoryIds): void {
            $workshop->update($data);
            $workshop->categories()->sync($categoryIds);
        });

        return to_route('artisan.profile.edit')->with('success', 'Đã cập nhật hồ sơ xưởng.');
    }
}
