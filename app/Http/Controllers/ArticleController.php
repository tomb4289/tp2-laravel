<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('user')->latest()->paginate(10);
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:65535',
            'language' => 'required|in:en,fr',
        ]);

        Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => Auth::id(),
            'language' => $request->language,
        ]);

        return redirect()->route('articles.index')
            ->with('success', trans('lang.success_article_created'));
    }

    public function show(Article $article)
    {
        $article->load('user');
        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:65535',
            'language' => 'required|in:en,fr',
        ]);

        $article->update([
            'title' => $request->title,
            'content' => $request->content,
            'language' => $request->language,
        ]);

        return redirect()->route('articles.index')
            ->with('success', trans('lang.success_article_updated'));
    }

    public function destroy(Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', trans('lang.success_article_deleted'));
    }
}
