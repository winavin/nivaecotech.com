<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Display a listing of published blog posts.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $category = $request->query('category');
        $tag = $request->query('tag');

        $query = Blog::query()
            ->with(['author', 'media'])
            ->published();

        if ($search) {
            $query->search($search);
        }

        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        if ($tag) {
            $query->whereJsonContains('tags', $tag);
        }

        // Featured spotlight blog post (if no search/filter is active, get top featured)
        $featuredBlog = null;
        if (! $search && (! $category || $category === 'all') && ! $tag) {
            $featuredBlog = Blog::query()
                ->with(['author', 'media'])
                ->published()
                ->featured()
                ->latest('published_at')
                ->first();
        }

        $blogs = (clone $query)
            ->when($featuredBlog, fn ($q) => $q->where('id', '!=', $featuredBlog->id))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = [
            'All Topics' => 'all',
            'Solar Parks' => 'Solar Parks',
            'Rooftop EPC' => 'Rooftop EPC',
            'Policy & Regulations' => 'Policy & Regulations',
            'O&M Insights' => 'O&M Insights',
            'Clean Energy Financing' => 'Clean Energy Financing',
            'Storage & Innovation' => 'Storage & Innovation',
        ];

        return view('pages.guest.blogs.index', [
            'blogs' => $blogs,
            'featuredBlog' => $featuredBlog,
            'categories' => $categories,
            'activeCategory' => $category ?? 'all',
            'search' => $search,
            'tag' => $tag,
        ]);
    }

    /**
     * Display a specific published blog post.
     */
    public function show(string $slug): View
    {
        $blog = Blog::with(['author', 'media'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Check view permissions: published post is public; drafts only viewable by author or super admin
        if (! $blog->isPubliclyViewable()) {
            /** @var User|null $user */
            $user = auth()->user();
            abort_unless($user && $blog->canManage($user), 404);
        } else {
            // Record view count
            $blog->recordView();
        }

        // Related articles from the same category or latest
        $relatedBlogs = Blog::query()
            ->with(['author', 'media'])
            ->published()
            ->where('id', '!=', $blog->id)
            ->where(function ($q) use ($blog) {
                $q->where('category', $blog->category)
                    ->orWhere('is_featured', true);
            })
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.guest.blogs.show', [
            'blog' => $blog,
            'relatedBlogs' => $relatedBlogs,
        ]);
    }
}
