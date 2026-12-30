<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsService;
use App\Services\StudioData;
use App\Support\AdminImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(private readonly StudioData $studioData) {}

    public function index(): View
    {
        return view('pages.admin.services.index', [
            'pageKey' => 'services',
            'services' => CmsService::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.services.form', [
            'pageKey' => 'services',
            'service' => new CmsService([
                'no' => '0'.(CmsService::query()->count() + 1),
                'image' => 'duno-custom-website-development-kashmir.webp',
                'is_published' => true,
                'sort_order' => (CmsService::query()->max('sort_order') ?? 0) + 1,
            ]),
            'images' => $this->studioData->availableImages(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateService($request);
        $service = CmsService::query()->create($data);
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.services.index')
            ->with('status', "Service \"{$service->title}\" created.");
    }

    public function edit(CmsService $service): View
    {
        return view('pages.admin.services.form', [
            'pageKey' => 'services',
            'service' => $service,
            'images' => $this->studioData->availableImages(),
        ]);
    }

    public function update(Request $request, CmsService $service): RedirectResponse
    {
        $data = $this->validateService($request, $service);
        $service->update($data);
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.services.index')
            ->with('status', "Updated service \"{$service->title}\".");
    }

    public function destroy(CmsService $service): RedirectResponse
    {
        $title = $service->title;
        $service->delete();
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.services.index')
            ->with('status', "Removed service \"{$title}\".");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateService(Request $request, ?CmsService $service = null): array
    {
        $validated = $request->validate([
            'no' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:160'],
            'service_key' => [
                'nullable',
                'string',
                'max:80',
                Rule::unique('cms_services', 'service_key')->ignore($service?->id),
            ],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('cms_services', 'slug')->ignore($service?->id),
            ],
            'short' => ['required', 'string', 'max:600'],
            'body' => ['required', 'string', 'max:2500'],
            'items_text' => ['required', 'string', 'max:3000'],
            'image_select' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $slug = Str::slug((string) (($validated['slug'] ?? null) ?: $validated['title']));
        $key = Str::slug((string) (($validated['service_key'] ?? null) ?: $validated['title']));
        $img = AdminImageUploader::resolveImage(
            $request->file('image_file'),
            $validated['image_select'] ?? $service?->image,
            'services',
            $slug,
            'duno-custom-website-development-kashmir.webp'
        );

        return [
            'no' => $validated['no'],
            'service_key' => $key,
            'slug' => $slug,
            'title' => $validated['title'],
            'short' => $validated['short'],
            'body' => $validated['body'],
            'items' => AdminImageUploader::linesToArray($validated['items_text']),
            'image' => $img,
            'alt' => ($validated['alt'] ?? null) ?: "{$validated['title']} showcase by Duno in Kashmir",
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? ($service?->sort_order ?? 10)),
        ];
    }
}
