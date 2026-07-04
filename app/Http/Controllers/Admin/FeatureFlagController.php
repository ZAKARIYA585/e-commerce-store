<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeatureFlag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeatureFlagController extends Controller
{
    public function index(): View
    {
        return view('admin.features.index', [
            'groups' => FeatureFlag::orderBy('group')->orderBy('name')->get()->groupBy('group'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        foreach (FeatureFlag::all() as $flag) {
            $flag->update(['enabled' => $request->boolean("features.{$flag->key}")]);
        }

        return back()->with('status', 'Feature settings updated.');
    }
}
