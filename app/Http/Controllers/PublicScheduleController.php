<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\WebsiteInformation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicScheduleController extends Controller
{
    private const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'day' => ['nullable', Rule::in(self::DAYS)],
        ]);

        $search = trim($validated['search'] ?? '');
        $day = $validated['day'] ?? '';

        $schedules = Schedule::query()
            ->with(['officers', 'departments'])
            ->where('is_active', true)
            ->whereIn('day', self::DAYS)
            ->when($day !== '', fn ($query) => $query->where('day', $day))
            ->when(
                $search !== '',
                fn ($query) => $query->whereHas(
                    'officers',
                    fn ($officers) => $officers->where('name', 'like', "%{$search}%"),
                ),
            )
            ->orderBy('sort_order')
            ->orderBy('day')
            ->get();

        $introduction = WebsiteInformation::query()
            ->where('slug', 'schedule-intro')
            ->where('is_published', true)
            ->first();

        return view('pages.schedule', [
            'days' => self::DAYS,
            'day' => $day,
            'introduction' => $introduction,
            'schedules' => $schedules,
            'search' => $search,
        ]);
    }
}
