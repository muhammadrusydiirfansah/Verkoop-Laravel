<?php

namespace App\Http\Controllers;

use App\Models\WebsiteInformation;
use Illuminate\View\View;

class PublicConsignmentController extends Controller
{
    public function index(): View
    {
        $information = WebsiteInformation::query()
            ->where('is_published', true)
            ->whereIn('section', ['consignment', 'consignment_steps', 'consignment_criteria'])
            ->orderBy('section')
            ->orderBy('sort_order')
            ->get();

        return view('pages.consignment', [
            'criteria' => $information
                ->where('section', 'consignment_criteria')
                ->reject(fn ($item) => $item->slug === 'consignment-criteria-heading')
                ->values(),
            'criteriaHeading' => $information->firstWhere('slug', 'consignment-criteria-heading'),
            'introduction' => $information->firstWhere('slug', 'consignment-intro'),
            'steps' => $information->where('section', 'consignment_steps')->values(),
        ]);
    }
}
