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
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center border-bottom-0">
                    <h3 class="card-title text-primary mb-0 font-weight-bold">
                        <i class="la la-info-circle me-1"></i> Category Details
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
                    {{-- Category Name --}}
                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase">Category Name</label>
                        <h2 class="font-weight-bold mb-0">{{ $entry->name }}</h2>
                    </div>

                    {{-- Slug --}}
                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase mb-2">Slug</label>
                        <div>
                            <span class="badge bg-secondary text-white font-monospace py-2 px-3 fs-5 rounded shadow-xs">
                                {{ $entry->slug }}
                            </span>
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

        {{-- Right Column: Associated Dresses --}}
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header py-3 border-bottom-0">
                    <h3 class="card-title text-primary mb-0 font-weight-bold">
                        <i class="la la-tshirt me-1"></i> Assigned Dresses ({{ $entry->dresses->count() }})
                    </h3>
                </div>
                <div class="card-body pt-1">
                    @if ($entry->dresses->count() > 0)
                        <div class="list-group list-group-flush overflow-auto" style="max-height: 400px;">
                            @foreach ($entry->dresses as $dress)
                                <a href="{{ backpack_url('dress/' . $dress->id . '/show') }}" class="list-group-item list-group-item-action d-flex align-items-center py-3 border-bottom border-secondary">
                                    <div class="avatar avatar-md me-3 rounded border bg-light d-flex align-items-center justify-content-center overflow-hidden" style="width: 48px; height: 48px; min-width: 48px;">
                                        @if ($dress->image)
                                            <img src="{{ Storage::url($dress->image) }}" class="img-fluid" style="max-height: 44px; object-fit: contain;">
                                        @else
                                            <i class="la la-image opacity-50"></i>
                                        @endif
                                    </div>
                                    <div class="flex-fill">
                                        <div class="font-weight-bold text-white mb-0">{{ $dress->name }}</div>
                                        <div class="text-muted small">Code: <span class="font-monospace">{{ $dress->code }}</span> | Size: {{ strtoupper($dress->size) }}</div>
                                    </div>
                                    <span class="btn btn-sm btn-outline-secondary">
                                        <i class="la la-eye"></i> View
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="la la-tshirt la-4x mb-2 opacity-30"></i>
                            <p class="mb-0">No dresses are currently assigned to this category.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection