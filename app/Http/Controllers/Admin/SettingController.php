<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', ['settings' => Setting::pluck('value', 'key')]);
    }

    public function footer(): View
    {
        return view('admin.settings.footer', ['settings' => Setting::pluck('value', 'key')]);
    }

    public function hero(): View
    {
        return view('admin.settings.hero', ['settings' => Setting::pluck('value', 'key')]);
    }

    public function advertisement(): View
    {
        return view('admin.settings.advertisement', ['settings' => Setting::pluck('value', 'key')]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['maintenance_mode'] = $request->boolean('maintenance_mode');

        foreach (['logo', 'favicon'] as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $data[$fileKey] = $request->file($fileKey)->store('settings', 'public');
            }
        }

        foreach ($data as $key => $value) {
            Setting::setValue($key, $value, 'store', is_array($value) ? 'array' : 'string');
        }

        return back()->with('status', 'Settings saved.');
    }

    public function updateHero(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'hero_kicker' => ['nullable', 'string', 'max:100'],
            'hero_title' => ['required', 'string', 'max:160'],
            'hero_subtitle' => ['nullable', 'string', 'max:500'],
            'hero_button_text' => ['nullable', 'string', 'max:60'],
            'hero_button_url' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($data as $key => $value) {
            Setting::setValue($key, $value, 'store', 'string');
        }

        return back()->with('status', 'Homepage hero saved.');
    }

    public function updateAdvertisement(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'advertisement_enabled' => ['nullable', 'boolean'],
            'advertisement_text' => ['nullable', 'string', 'max:255'],
            'advertisement_button_text' => ['nullable', 'string', 'max:60'],
            'advertisement_button_url' => ['nullable', 'string', 'max:255'],
        ]);
        $data['advertisement_enabled'] = $request->boolean('advertisement_enabled');

        foreach ($data as $key => $value) {
            Setting::setValue($key, $value, 'store', is_bool($value) ? 'boolean' : 'string');
        }

        return back()->with('status', 'Advertisement bar saved.');
    }

    public function updateFooter(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:191'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'footer_about' => ['nullable', 'string', 'max:500'],
            'copyright_text' => ['nullable', 'string', 'max:191'],
            'social_links' => ['nullable', 'array'],
            'social_links.facebook' => ['nullable', 'string', 'max:255'],
            'social_links.instagram' => ['nullable', 'string', 'max:255'],
            'social_links.whatsapp' => ['nullable', 'string', 'max:255'],
            'social_links.youtube' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        foreach ($data as $key => $value) {
            Setting::setValue($key, $value, 'store', is_array($value) ? 'array' : 'string');
        }

        return back()->with('status', 'Footer settings saved.');
    }
}
