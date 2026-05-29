@extends(backpack_view('blank'))

@php
    $defaultBreadcrumbs = [
      trans('backpack::crud.admin') => url(config('backpack.base.route_prefix'), 'dashboard'),
      $crud->entity_name_plural => url($crud->route),
      trans('backpack::crud.preview') => false,
    ];

    $breadcrumbs = $breadcrumbs ?? $defaultBreadcrumbs;
@endphp

@section('header')
    <div class="container-fluid d-flex justify-content-between my-3">
        <section class="header-operation animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
            <h1 class="text-capitalize mb-0" bp-section="page-heading">{!! $crud->getHeading() ?? $crud->entity_name_plural !!}</h1>
            @if ($crud->hasAccess('list'))
                <p class="ms-2 ml-2 mb-0" bp-section="page-subheading-back-button">
                    <small><a href="{{ $crud->getOperationSetting('backToAllEntriesUrl') ?? url($crud->route) }}" class="font-sm"><i class="la la-angle-double-left"></i> {{ trans('backpack::crud.back_to_all') }} <span>{{ $crud->entity_name_plural }}</span></a></small>
                </p>
            @endif
        </section>
    </div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        {{-- Left Column: Dress Image Showcase --}}
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-img-top text-center p-3 d-flex align-items-center justify-content-center" style="min-height: 350px;">
                    @if ($entry->image)
                        <img src="{{ Storage::url($entry->image) }}" 
                             class="img-fluid rounded shadow-sm" 
                             style="max-height: 320px; object-fit: contain;" 
                             alt="{{ $entry->name }}">
                    @else
                        <div class="text-muted text-center py-5">
                            <i class="la la-image la-5x mb-2 opacity-50"></i>
                            <p class="mb-0">No Image Available</p>
                        </div>
                    @endif
                </div>
                <div class="card-body border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small">Dress Code</span>
                        <span class="badge bg-secondary text-white font-monospace">{{ $entry->code }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small">Size</span>
                        <span class="badge bg-blue text-white text-uppercase">{{ $entry->size }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small">Rent Price</span>
                        <span class="font-weight-bold text-success">Rp {{ number_format($entry->price, 0, ',', '.') }}/day</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small">Availability</span>
                        @if ($entry->stock > 0)
                            <span class="badge bg-success text-white">In Stock ({{ $entry->stock }} left)</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Detailed Specifications --}}
        <div class="col-md-8 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center border-bottom-0">
                    <h3 class="card-title text-primary mb-0 font-weight-bold">
                        <i class="la la-info-circle me-1"></i> Dress Specifications
                    </h3>
                    <div class="card-actions">
                        @if ($crud->hasAccess('update'))
                            <a href="{{ url($crud->route.'/'.$entry->getKey().'/edit') }}" class="btn btn-primary btn-sm me-1">
                                <i class="la la-edit"></i> {{ trans('backpack::crud.edit') }}
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-body pt-1">
                    {{-- Dress Name --}}
                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase">Dress Name</label>
                        <h2 class="font-weight-bold mb-0">{{ $entry->name }}</h2>
                    </div>

                    {{-- Categories --}}
                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase mb-2">Categories</label>
                        <div>
                            @forelse ($entry->categories as $category)
                                <span class="badge bg-primary bg-opacity-50 me-1 py-1 px-2 fs-5 rounded-pill shadow-xs text-white">
                                    <i class="la la-tag"></i> {{ $category->name }}
                                </span>
                            @empty
                                <span class="text-muted font-italic">Uncategorized</span>
                            @endforelse
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase">Description</label>
                        <div class="p-3" 
                        {{-- style="white-space: pre-line; line-height: 1.6;" --}}
                        >
                            {{ $entry->description ?: 'No description provided.' }}
                        </div>
                    </div>
                    
                    {{-- Audit Info --}}
                    <div class="mt-5 border-top pt-3">
                        <div class="row text-muted small">
                            <div class="col-sm-6 mb-2">
                                <i class="la la-calendar"></i> <strong>Created At:</strong> {{ $entry->created_at ? $entry->created_at->format('M d, Y H:i') : '-' }}
                            </div>
                            <div class="col-sm-6 mb-2">
                                <i class="la la-history"></i> <strong>Last Updated:</strong> {{ $entry->updated_at ? $entry->updated_at->format('M d, Y H:i') : '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
