@extends('backend.app')

@php
    $isEdit = (bool) $page;
    $val = fn ($field, $default = null) => old($field, $isEdit ? ($page->{$field} ?? $default) : $default);
@endphp

@section('content')
    <div class="container-fluid py-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-search me-2 text-primary"></i>{{ $isEdit ? 'Edit Page SEO' : 'Add Page SEO' }}
                    </h5>
                    <a href="{{ route('page-seo.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Back to List
                    </a>
                </div>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ $isEdit ? route('page-seo.update', $page->id) : route('page-seo.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Page URL or path <span class="text-danger">*</span></label>
                            <input type="text" name="page_path" class="form-control" required
                                value="{{ $val('page_path') }}"
                                placeholder="e.g. /about-us  or  https://myitronline.com/services/e-filing-services">
                            <div class="form-text">Use <code>/</code> for the homepage. The full URL can be pasted; only the path is saved.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Page name (for this list)</label>
                            <input type="text" name="page_name" class="form-control" value="{{ $val('page_name') }}" placeholder="e.g. About Us">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Title tag</label>
                            <input type="text" name="meta_title" id="meta_title" class="form-control" maxlength="255"
                                value="{{ $val('meta_title') }}" placeholder="Leave empty to keep the page's default title">
                            <div class="form-text"><span id="meta_title_count">0</span> characters (aim for 50–60)</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" class="form-control" rows="3" maxlength="500"
                                placeholder="Leave empty to keep the page's default description">{{ $val('meta_description') }}</textarea>
                            <div class="form-text"><span id="meta_description_count">0</span> characters (aim for 140–160)</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">H1 (main heading on the page)</label>
                            <input type="text" name="h1" class="form-control" maxlength="255"
                                value="{{ $val('h1') }}" placeholder="Leave empty to keep the page's default H1">
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                    {{ $val('is_active', 1) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Live on the website</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>{{ $isEdit ? 'Save changes' : 'Save' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        ['meta_title', 'meta_description'].forEach(function (id) {
            var input = document.getElementById(id), out = document.getElementById(id + '_count');
            var update = function () { out.textContent = input.value.length; };
            input.addEventListener('input', update); update();
        });
    </script>
@endsection
