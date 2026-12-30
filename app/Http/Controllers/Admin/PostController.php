<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JournalPost;
use App\Services\StudioData;
use App\Support\AdminImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(private readonly StudioData $studioData) {}

    public function index(Request $request): View
    {
        $tag = (string) $request->query('tag', 'All');
        $query = JournalPost::query()->orderBy('sort_order')->orderByDesc('date');

        if ($tag !== 'All' && $tag !== '') {
            $query->where('tag', $tag);
        }

        return view('pages.admin.posts.index', [
            'pageKey' => 'posts',
            'posts' => $query->get(),
            'activeTag' => $tag,
            'tags' => $this->studioData->postTags(),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.posts.form', [
            'pageKey' => 'posts',
            'post' => new JournalPost([
                'date' => date('Y-m-d'),
                'read' => 5,
                'tag' => 'Architecture',
                'author_slug' => 'irfan-manzoor',
                'author_name' => 'Irfan Manzoor',
                'image' => 'duno-laravel-redis-software-architecture-kashmir.webp',
                'is_published' => true,
                'sort_order' => (JournalPost::query()->max('sort_order') ?? 0) + 1,
            ]),
            'images' => $this->studioData->availableImages(),
            'teamMembers' => $this->studioData->team(),
            'serviceSlugs' => array_column($this->studioData->servicePages(), 'nav_label', 'slug'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);
        $post = JournalPost::query()->create($data);
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', "Article \"{$post->title}\" created.");
    }

    public function edit(JournalPost $post): View
    {
        return view('pages.admin.posts.form', [
            'pageKey' => 'posts',
            'post' => $post,
            'images' => $this->studioData->availableImages(),
            'teamMembers' => $this->studioData->team(),
            'serviceSlugs' => array_column($this->studioData->servicePages(), 'nav_label', 'slug'),
        ]);
    }

    public function update(Request $request, JournalPost $post): RedirectResponse
    {
        $data = $this->validatePost($request, $post);
        $post->update($data);
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', "Updated \"{$post->title}\".");
    }

    public function destroy(JournalPost $post): RedirectResponse
    {
        $title = $post->title;
        $post->delete();
        AdminImageUploader::ensureCmsActive();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', "Deleted article \"{$title}\".");
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePost(Request $request, ?JournalPost $post = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'nullable',
                'string',
                'max:160',
                Rule::unique('journal_posts', 'slug')->ignore($post?->id),
            ],
            'tag' => ['required', 'string', 'max:80'],
            'date' => ['required', 'date'],
            'read' => ['required', 'integer', 'min:1', 'max:45'],
            'author_slug' => ['required', 'string', 'max:100'],
            'related_service' => ['nullable', 'string', 'max:120'],
            'excerpt' => ['required', 'string', 'max:600'],
            'body_text' => ['required', 'string', 'max:20000'],
            'image_select' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $slug = Str::slug((string) (($validated['slug'] ?? null) ?: $validated['title']));
        if ($slug === '') {
            $slug = 'insight-'.Str::lower(Str::random(6));
        }

        $authorMember = $this->studioData->findTeamMember($validated['author_slug']);
        $authorName = $authorMember['name'] ?? 'Irfan Manzoor';

        $img = AdminImageUploader::resolveImage(
            $request->file('image_file'),
            $validated['image_select'] ?? $post?->image,
            'posts',
            $slug,
            'duno-laravel-redis-software-architecture-kashmir.webp'
        );

        return [
            'title' => $validated['title'],
            'slug' => $slug,
            'tag' => $validated['tag'],
            'date' => $validated['date'],
            'updated_at_display' => date('Y-m-d'),
            'read' => (int) $validated['read'],
            'author_slug' => $validated['author_slug'],
            'author_name' => $authorName,
            'related_service' => ($validated['related_service'] ?? null) ?: 'website-development',
            'excerpt' => $validated['excerpt'],
            'body' => AdminImageUploader::paragraphsToArray($validated['body_text']),
            'image' => $img,
            'alt' => ($validated['alt'] ?? null) ?: $validated['title'],
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? ($post?->sort_order ?? 10)),
        ];
    }
}
