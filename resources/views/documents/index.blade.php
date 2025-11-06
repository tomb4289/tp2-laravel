@extends('layouts.app')

@section('title', trans('Documents'))

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="bi bi-folder-fill me-2 text-primary"></i>
                        @lang('Documents')
                    </h1>
                    <p class="text-muted mb-0">@lang('File directory for students')</p>
                </div>
                @auth
                <div>
                    <a href="{{ route('documents.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        @lang('Upload Document')
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </div>

    <div class="row justify-content-center mt-5 mb-5">
        <div class="col-md-12">
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title">@lang('Documents')</h5>
                </div>
                <div class="card-body">
                    @if($documents->count() > 0)
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">@lang('Title')</th>
                                    <th scope="col">@lang('File Name')</th>
                                    <th scope="col">@lang('Type')</th>
                                    <th scope="col">@lang('Language')</th>
                                    <th scope="col">@lang('Author')</th>
                                    <th scope="col">@lang('Date')</th>
                                    <th scope="col">@lang('Actions')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documents as $document)
                                <tr>
                                    <th scope="row">{{ $document->id }}</th>
                                    <td>{{ $document->title }}</td>
                                    <td>{{ $document->file_name }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ strtoupper($document->file_type) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ strtoupper($document->language) }}</span>
                                    </td>
                                    <td>{{ $document->user->name }}</td>
                                    <td>{{ $document->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('documents.download', $document) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            @auth
                                            @if($document->user_id === Auth::id())
                                            <a href="{{ route('documents.edit', $document) }}" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('documents.destroy', $document) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('@lang('Are you sure you want to delete this document?')')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                            @endif
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $documents->links() }}
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-folder text-muted" style="font-size: 4rem;"></i>
                            <h4 class="text-muted mt-3">@lang('No documents yet')</h4>
                            <p class="text-muted">@lang('Be the first to upload a document!')</p>
                            @auth
                            <a href="{{ route('documents.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>
                                @lang('Upload Document')
                            </a>
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

