<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\StudioData;
use App\Support\AdminImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private readonly StudioData $studioData) {}

    public function index(Request $request): View
    {
        $category = (string) $request->query('category', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Project::query()->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id');

        if ($category !== 'all' && $category !== '') {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('client', 'like', "%{$search}%")
                    ->orWhere('industry', 'like', "%{$search}%")
                    ->orWhere('kind', 'like', "%{$search}%");
            });
        }

        return view('pages.admin.projects.index', [
            'pageKey' => 'projects',
            'projects' => $query->get(),
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.projects.form', [
            'pageKey' => 'projects',
            'project' => new Project([
                'year' => (int) date('Y'),
                'category' => 'software',
                'is_published' => true,
                'sort_order' => (Project::query()->max('sort_order') ?? 0) + 1,
                'image' => 'duno-stayos-hotel-management-pms-kashmir.webp',
            ]),
            'images' => $this->studioData->availableImages(),
            'serviceSlugs' => array_column($this->studioData->servicePages(), 'nav_label', 'slug'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);
        $project = Project::query()->create($data);
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', "Project \"{$project->title}\" published cleanly.");
    }

    public function edit(Project $project): View
    {
        return view('pages.admin.projects.form', [
            'pageKey' => 'projects',
            'project' => $project,
            'images' => $this->studioData->availableImages(),
            'serviceSlugs' => array_column($this->studioData->servicePages(), 'nav_label', 'slug'),
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validateProject($request, $project);
        $project->update($data);
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', "Updated \"{$project->title}\".");
    }

    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;
        $project->delete();
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', "Removed project \"{$title}\".");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProject(Request $request, ?Project $project = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => [
                'nullable',
                'string',
                'max:140',
                Rule::unique('projects', 'slug')->ignore($project?->id),
            ],
            'client' => ['required', 'string', 'max:160'],
            'industry' => ['required', 'string', 'max:160'],
            'kind' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', Rule::in(['websites', 'software', 'ecommerce', 'media'])],
            'year' => ['required', 'integer', 'min:2020', 'max:2035'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'live_status' => ['nullable', 'string', 'max:255'],
            'intro' => ['required', 'string', 'max:2000'],
            'challenge' => ['required', 'string', 'max:4000'],
            'approach' => ['required', 'string', 'max:4000'],
            'features_text' => ['nullable', 'string', 'max:4000'],
            'stack_text' => ['nullable', 'string', 'max:1000'],
            'role_text' => ['nullable', 'string', 'max:1000'],
            'related_services' => ['nullable', 'array'],
            'related_services.*' => ['string', 'max:100'],
            'result_1_val' => ['nullable', 'string', 'max:60'],
            'result_1_lbl' => ['nullable', 'string', 'max:120'],
            'result_2_val' => ['nullable', 'string', 'max:60'],
            'result_2_lbl' => ['nullable', 'string', 'max:120'],
            'result_3_val' => ['nullable', 'string', 'max:60'],
            'result_3_lbl' => ['nullable', 'string', 'max:120'],
            'highlight_text' => ['nullable', 'string', 'max:500'],
            'highlight_who' => ['nullable', 'string', 'max:160'],
            'image_select' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'alt' => ['nullable', 'string', 'max:255'],
            'extra_select' => ['nullable', 'string', 'max:255'],
            'extra_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'extra_alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $slug = Str::slug((string) (($validated['slug'] ?? null) ?: $validated['title']));
        if ($slug === '') {
            $slug = 'project-'.Str::lower(Str::random(6));
        }

        $primaryImg = AdminImageUploader::resolveImage(
            $request->file('image_file'),
            $validated['image_select'] ?? $project?->image,
            'projects',
            $slug,
            'duno-stayos-hotel-management-pms-kashmir.webp'
        );

        $extraImg = AdminImageUploader::resolveImage(
            $request->file('extra_file'),
            $validated['extra_select'] ?? $project?->extra,
            'projects',
            $slug.'-detail',
            $primaryImg
        );

        $results = [];
        foreach ([1, 2, 3] as $n) {
            $val = trim((string) ($validated["result_{$n}_val"] ?? ''));
            $lbl = trim((string) ($validated["result_{$n}_lbl"] ?? ''));
            if ($val !== '' && $lbl !== '') {
                $results[] = ['value' => $val, 'suffix' => '', 'label' => $lbl];
            }
        }

        $highlightText = trim((string) ($validated['highlight_text'] ?? ''));

        return [
            'title' => $validated['title'],
            'slug' => $slug,
            'client' => $validated['client'],
            'industry' => $validated['industry'],
            'kind' => $validated['kind'],
            'category' => $validated['category'],
            'year' => (int) $validated['year'],
            'live_url' => ($validated['live_url'] ?? null) ?: null,
            'live_status' => ($validated['live_status'] ?? null) ?: 'Verified Duno showcase',
            'intro' => $validated['intro'],
            'challenge' => $validated['challenge'],
            'approach' => $validated['approach'],
            'features' => AdminImageUploader::linesToArray($validated['features_text'] ?? ''),
            'stack' => AdminImageUploader::commaToArray($validated['stack_text'] ?? ''),
            'role' => AdminImageUploader::commaToArray($validated['role_text'] ?? ''),
            'related_services' => array_values($validated['related_services'] ?? []),
            'results' => $results !== [] ? $results : ($project?->results ?? []),
            'highlight' => $highlightText !== ''
                ? ['text' => $highlightText, 'who' => trim((string) ($validated['highlight_who'] ?? '')) ?: "Architecture Note · {$validated['title']}"]
                : ['text' => $validated['intro'], 'who' => "Architecture Note · {$validated['title']}"],
            'image' => $primaryImg,
            'alt' => ($validated['alt'] ?? null) ?: "{$validated['title']} software project built by Duno in Kashmir",
            'extra' => $extraImg,
            'extra_alt' => ($validated['extra_alt'] ?? null) ?: "{$validated['title']} user interface overview",
            'is_published' => $request->boolean('is_published'),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? ($project?->sort_order ?? 10)),
        ];
    }
}
