@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left me-1"></i>@lang('Back')
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="h3 mb-2">{{ $article->title }}</h1>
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
                        <div class="btn-group">
                            <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil me-1"></i>@lang('Edit')
                            </a>
                            <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('@lang('Are you sure you want to delete this article?')')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash me-1"></i>@lang('Delete')
                                </button>
                            </form>
                        </div>
                        @endif
                        @endauth
                    </div>
                    <hr>
                    <div class="article-content">
                        {!! nl2br(e($article->content)) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

