@extends('layouts.app')

@section('title', trans('Forum'))

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="bi bi-chat-dots-fill me-2 text-primary"></i>
                        @lang('Forum')
                    </h1>
                    <p class="text-muted mb-0">@lang('View and share articles with other students')</p>
                </div>
                @auth
                <div>
                    <a href="{{ route('articles.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        @lang('New Article')
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if($articles->count() > 0)
                @foreach($articles as $article)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h5 class="card-title">
                                        <a href="{{ route('articles.show', $article) }}" class="text-decoration-none">
                                            {{ $article->title }}
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted mb-2">
                                        {{ Str::limit($article->content, 200) }}
                                    </p>
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>{{ $article->user->name }}
                                        <span class="ms-3">
                                            <i class="bi bi-calendar me-1"></i>{{ $article->created_at->format('M d, Y') }}
                                        </span>
                                        <span class="ms-3">
                                            <span class="badge bg-secondary">{{ strtoupper($article->language ?? 'en') }}</span>
                                        </span>
                                    </small>
                                </div>
                                @auth
                                @if($article->user_id === Auth::id())
                                <div class="btn-group ms-3">
                                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('@lang('Are you sure you want to delete this article?')')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($articles->hasPages())
                    <div class="mt-4">
                        {{ $articles->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-chat-dots text-muted" style="font-size: 4rem;"></i>
                        <h4 class="text-muted mt-3">@lang('No articles yet')</h4>
                        <p class="text-muted">@lang('Be the first to share an article!')</p>
                        @auth
                        <a href="{{ route('articles.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>
                            @lang('New Article')
                        </a>
                        @endauth
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

