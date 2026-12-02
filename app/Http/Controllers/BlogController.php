<?php

namespace App\Http\Controllers;

use App\Support\Blog;

class BlogController extends Controller
{
    /** /blog and /blog/category/{category} */
    public function index(?string $category = null)
    {
        $categories = config('blog.categories');
        abort_if($category !== null && ! array_key_exists($category, $categories), 404);

        $all = Blog::all();

        return view('blog.index', [
            'config' => \App\Models\SitePage::content('blog'),
            'posts' => $category ? $all->where('category', $category)->values() : $all,
            'category' => $category,
            'counts' => collect($categories)->map(fn ($label, $key) => $all->where('category', $key)->count()),
            'total' => $all->count(),
        ]);
    }

    /** /blog/{slug} */
    public function show(string $slug)
    {
        $post = Blog::find($slug);
        abort_unless($post, 404);

        $others = Blog::all()->where('slug', '!=', $slug);
        $related = $others->where('category', $post['category'])
            ->merge($others->where('category', '!=', $post['category']))
            ->take(3)
            ->values();

        return view('blog.show', ['post' => $post, 'related' => $related]);
    }
}
