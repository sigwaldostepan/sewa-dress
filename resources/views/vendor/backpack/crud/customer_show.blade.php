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
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 overflow-hidden">
                {{-- Banner/Header with modern background --}}
                <div class="bg-primary bg-gradient py-4 text-center text-white" style="min-height: 120px; position: relative;">
                    <div class="avatar avatar-xl rounded-circle border border-4 border-white bg-white text-primary shadow-sm d-inline-flex align-items-center justify-content-center" style="width: 90px; height: 90px; font-size: 2.2rem; font-weight: bold; position: absolute; bottom: -45px; left: 50%; transform: translateX(-50%);">
                        {{ strtoupper(substr($entry->name, 0, 1)) }}
                    </div>
                </div>
                
                {{-- Body content --}}
                <div class="card-body pt-5 text-center mt-3">
                    <h2 class="font-weight-bold mb-1">{{ $entry->name }}</h2>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill mb-4">Registered Customer</span>
                    
                    <div class="border-top border-secondary my-4"></div>

                    {{-- Customer details list --}}
                    <div class="text-start px-md-4">
                        {{-- Phone field --}}
                        <div class="d-flex align-items-center mb-4">
                            <div class="avatar bg-primary bg-opacity-10 text-primary me-3 rounded d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                <i class="la la-phone fs-3"></i>
                            </div>
                            <div>
                                <label class="text-muted small text-uppercase mb-0">Phone Number</label>
                                <div class="fs-4"><a href="tel:{{ $entry->phone }}" class="text-decoration-none text-white fw-bold">{{ $entry->phone }}</a></div>
                            </div>
                        </div>

                        {{-- Address field --}}
                        <div class="d-flex align-items-start mb-4">
                            <div class="avatar bg-success bg-opacity-10 text-success me-3 rounded d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; min-width: 42px;">
                                <i class="la la-map-marker fs-3"></i>
                            </div>
                            <div>
                                <label class="text-muted small text-uppercase mb-0">Address</label>
                                <div class="fs-4 text-white fw-bold" style="line-height: 1.5;">{{ $entry->address }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="border-top border-secondary my-4"></div>

                    {{-- Action buttons --}}
                    <div class="d-flex justify-content-between align-items-center px-md-4 mb-2">
                        <div class="text-muted small">
                            <i class="la la-calendar"></i> Added: {{ $entry->created_at ? $entry->created_at->format('M d, Y') : '-' }}
                        </div>
                        <div class="card-actions">
                            @if ($crud->hasAccess('update'))
                                <a href="{{ url($crud->route.'/'.$entry->getKey().'/edit') }}" class="btn btn-primary btn-sm px-3">
                                    <i class="la la-edit"></i> Edit Details
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection