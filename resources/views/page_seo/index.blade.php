@extends('backend.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light border-0 py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-search me-2 text-primary"></i>Page SEO (myitronline.com)</h5>
                        <small class="text-muted">Title, Meta Description and H1 per page. Changes are live on the next page load.</small>
                    </div>
                    <a href="{{ route('page-seo.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Add Page
                    </a>
                </div>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="GET" class="row g-2 mb-3">
                    <div class="col-md-6">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Search by path, page name or title">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Search</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Page</th>
                                <th>Title</th>
                                <th>Meta Description</th>
                                <th>H1</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pages as $page)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $page->page_name ?: '—' }}</div>
                                        <a href="https://myitronline.com{{ $page->page_path === '/' ? '' : $page->page_path }}"
                                            target="_blank" rel="noopener" class="small">{{ $page->page_path }}</a>
                                    </td>
                                    <td class="small">{{ \Illuminate\Support\Str::limit($page->meta_title, 60) ?: '—' }}</td>
                                    <td class="small">{{ \Illuminate\Support\Str::limit($page->meta_description, 80) ?: '—' }}</td>
                                    <td class="small">{{ \Illuminate\Support\Str::limit($page->h1, 50) ?: '—' }}</td>
                                    <td>
                                        @if ($page->is_active)
                                            <span class="badge bg-success">Live</span>
                                        @else
                                            <span class="badge bg-secondary">Off</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('page-seo.edit', $page->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('page-seo.destroy', $page->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Remove SEO settings for {{ $page->page_path }}? The page goes back to its default title/description/H1.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No pages yet. Click <strong>Add Page</strong> to set the Title, Meta Description or H1 of a page.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $pages->links() }}
            </div>
        </div>
    </div>
@endsection
