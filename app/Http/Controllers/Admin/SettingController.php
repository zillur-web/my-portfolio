<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Frontend\FrontendController;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(FrontendController $pages): View
    {
        return $pages->editor();
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = collect(Setting::groups())->flatMap(fn (array $fields): array => array_keys($fields));

        $rules = [];
        foreach ($keys as $key) {
            $rules[$key] = ['nullable', 'string', 'max:5000'];
        }

        $rules['cv'] = ['nullable', 'file', 'extensions:pdf,doc,docx', 'max:5120'];
        $rules['remove_cv'] = ['sometimes', 'boolean'];

        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => ['required', 'current_password'],
                'new_password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
        }

        $data = $request->validate($rules);

        foreach ($data as $key => $value) {
            if (in_array($key, ['cv', 'remove_cv'], true)) {
                continue;
            }

            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->storeCv($request);

        if ($request->filled('new_password')) {
            $request->user()->update([
                'password' => $request->string('new_password')->toString(),
            ]);
        }

        Setting::flushCache();

        return redirect()->route('admin.settings.edit')->with('status', 'Homepage text saved.');
    }

    private function storeCv(Request $request): void
    {
        if ($request->boolean('remove_cv') || $request->hasFile('cv')) {
            $this->deleteStoredCv();
        }

        if (! $request->hasFile('cv')) {
            return;
        }

        $file = $request->file('cv');
        $path = $file->store('cv', 'public');
        $name = basename($file->getClientOriginalName());

        Setting::query()->updateOrCreate(['key' => 'cv_path'], ['value' => $path]);
        Setting::query()->updateOrCreate(['key' => 'cv_name'], ['value' => $name !== '' ? $name : 'CV.pdf']);
    }

    private function deleteStoredCv(): void
    {
        $path = Setting::query()->where('key', 'cv_path')->value('value');

        if (is_string($path) && str_starts_with($path, 'cv/') && ! str_contains($path, '..')) {
            Storage::disk('public')->delete($path);
        }

        Setting::query()->whereIn('key', ['cv_path', 'cv_name'])->delete();
    }
}
