<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPackage;
use App\Services\StudioData;
use App\Support\AdminImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function __construct(private readonly StudioData $studioData) {}

    public function index(Request $request): View
    {
        $cat = (string) $request->query('cat', 'all');
        $query = CmsPackage::query()->orderBy('sort_order')->orderBy('id');

        if ($cat !== 'all' && $cat !== '') {
            $query->where('category_id', $cat);
        }

        return view('pages.admin.packages.index', [
            'pageKey' => 'packages',
            'packages' => $query->get(),
            'activeCat' => $cat,
            'categories' => $this->categoryMap(),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.packages.form', [
            'pageKey' => 'packages',
            'package' => new CmsPackage([
                'category_id' => 'static',
                'price_std' => '₹29,999',
                'price_mng' => '₹29,999',
                'period_std' => '+ zero hidden fees',
                'period_mng' => '+ ₹1,499/mo maintenance',
                'budget_match' => '₹15k – ₹35k',
                'is_published' => true,
                'sort_order' => (CmsPackage::query()->max('sort_order') ?? 0) + 1,
            ]),
            'categories' => $this->categoryMap(),
            'budgets' => $this->studioData->budgets(),
            'needsOptions' => $this->studioData->needs(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePackage($request);
        $package = CmsPackage::query()->create($data);
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.packages.index', ['cat' => $package->category_id])
            ->with('status', "Package tier \"{$package->name}\" created.");
    }

    public function edit(CmsPackage $package): View
    {
        return view('pages.admin.packages.form', [
            'pageKey' => 'packages',
            'package' => $package,
            'categories' => $this->categoryMap(),
            'budgets' => $this->studioData->budgets(),
            'needsOptions' => $this->studioData->needs(),
        ]);
    }

    public function update(Request $request, CmsPackage $package): RedirectResponse
    {
        $data = $this->validatePackage($request, $package);
        $package->update($data);
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.packages.index', ['cat' => $package->category_id])
            ->with('status', "Updated \"{$package->name}\".");
    }

    public function destroy(CmsPackage $package): RedirectResponse
    {
        $name = $package->name;
        $cat = $package->category_id;
        $package->delete();
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.packages.index', ['cat' => $cat])
            ->with('status', "Removed package \"{$name}\".");
    }

    /**
     * @return array<string, array{label: string, short: string, desc: string}>
     */
    private function categoryMap(): array
    {
        return [
            'static' => [
                'label' => 'Static Website',
                'short' => 'Static',
                'desc' => 'High-speed corporate websites and product landing pages.',
            ],
            'dynamic' => [
                'label' => 'Dynamic Website',
                'short' => 'Dynamic CMS',
                'desc' => 'CMS-managed portals with admin panels, roles, and lead workflows.',
            ],
            'ecommerce' => [
                'label' => 'E-Commerce Store',
                'short' => 'E-Commerce',
                'desc' => 'Online storefronts built around payments, inventory, and orders.',
            ],
            'webapp' => [
                'label' => 'Web App & SaaS',
                'short' => 'Web App & SaaS',
                'desc' => 'Custom business systems, CRM/PMS consoles, and SaaS platforms.',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePackage(Request $request, ?CmsPackage $package = null): array
    {
        $catMap = $this->categoryMap();
        $validated = $request->validate([
            'category_id' => ['required', Rule::in(array_keys($catMap))],
            'slug' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('cms_packages', 'slug')->ignore($package?->id),
            ],
            'tier' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:160'],
            'desc' => ['required', 'string', 'max:500'],
            'price_std' => ['required', 'string', 'max:60'],
            'price_mng' => ['required', 'string', 'max:60'],
            'period_std' => ['required', 'string', 'max:100'],
            'period_mng' => ['required', 'string', 'max:100'],
            'delivery' => ['required', 'string', 'max:80'],
            'scope' => ['required', 'string', 'max:120'],
            'budget_match' => ['required', 'string', 'max:60'],
            'cta' => ['required', 'string', 'max:80'],
            'needs' => ['nullable', 'array'],
            'needs.*' => ['string', 'max:80'],
            'features_text' => ['required', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $catMeta = $catMap[$validated['category_id']];
        $slug = Str::slug((string) (($validated['slug'] ?? null) ?: "{$validated['category_id']}-{$validated['name']}"));

        return [
            'category_id' => $validated['category_id'],
            'category_label' => $catMeta['label'],
            'category_short_label' => $catMeta['short'],
            'category_description' => $catMeta['desc'],
            'slug' => $slug,
            'tier' => $validated['tier'],
            'name' => $validated['name'],
            'desc' => $validated['desc'],
            'price_std' => $validated['price_std'],
            'price_mng' => $validated['price_mng'],
            'period_std' => $validated['period_std'],
            'period_mng' => $validated['period_mng'],
            'delivery' => $validated['delivery'],
            'scope' => $validated['scope'],
            'budget_match' => $validated['budget_match'],
            'cta' => $validated['cta'],
            'needs' => array_values($validated['needs'] ?? ['Custom Website']),
            'features' => AdminImageUploader::linesToArray($validated['features_text']),
            'featured' => $request->boolean('featured'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? ($package?->sort_order ?? 10)),
        ];
    }
}
