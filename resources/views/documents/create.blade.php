@extends('layouts.app')

@section('title', trans('Upload Document'))

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">
                <i class="bi bi-upload me-2 text-primary"></i>
                @lang('Upload Document')
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">@lang('Title')</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">@lang('File')</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                   id="file" name="file" accept=".pdf,.zip,.doc,.docx" required>
                            <small class="form-text text-muted">@lang('Allowed formats: PDF, ZIP, DOC, DOCX. Max size: 10MB')</small>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="language" class="form-label">@lang('Language')</label>
                            <select class="form-control @error('language') is-invalid @enderror" 
                                    id="language" name="language" required>
                                <option value="en" {{ old('language') == 'en' ? 'selected' : '' }}>@lang('English')</option>
                                <option value="fr" {{ old('language') == 'fr' ? 'selected' : '' }}>@lang('French')</option>
                            </select>
                            @error('language')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('documents.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>@lang('Back')
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>@lang('Upload')
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

