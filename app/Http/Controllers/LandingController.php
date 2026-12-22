<?php

namespace App\Http\Controllers;

use App\Models\OrganizationSetting;
use App\Models\ServiceCategory;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        return view('landing', [
            'settings' => OrganizationSetting::current(),
            'categories' => ServiceCategory::query()->active()->ordered()->limit(6)->get(),
        ]);
    }
}
