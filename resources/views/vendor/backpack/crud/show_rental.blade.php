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
    <div class="container-fluid d-flex justify-content-between my-3 d-print-none">
        <section class="header-operation animated fadeIn d-flex mb-2 align-items-baseline" bp-section="page-header">
            <h1 class="text-capitalize mb-0" bp-section="page-heading">
                Rental Invoice Details
            </h1>
            <p class="ms-2 ml-2 mb-0" bp-section="page-subheading-back-button">
                <small>
                    <a href="{{ url($crud->route) }}" class="font-sm text-secondary">
                        <i class="la la-angle-double-left"></i> {{ trans('backpack::crud.back_to_all') }} <span>{{ $crud->entity_name_plural }}</span>
                    </a>
                </small>
            </p>
        </section>
        
        <div>
            @if($crud->hasAccess('update'))
                <a href="{{ url($crud->route.'/'.$entry->getKey().'/edit') }}" class="btn btn-primary btn-sm shadow-sm rounded-pill px-3 font-weight-semibold ms-2">
                    <i class="la la-edit me-1"></i> Edit Rental
                </a>
            @endif
        </div>
    </div>
@endsection

@section('content')
<div class="container-fluid">
    {{-- Print Header (Only visible when printing) --}}
    <div class="d-none d-print-block mb-5 border-bottom pb-4">
        <div class="row align-items-center">
            <div class="col-8">
                <h2 class="text-primary fw-bold mb-0">SEWA DRESS</h2>
                <p class="text-muted small mb-0">Premium Dress Rental & Styling Services</p>
            </div>
            <div class="col-4 text-end">
                <h4 class="fw-bold mb-0">INVOICE</h4>
                <p class="text-muted small mb-0">#RENT-{{ str_pad($entry->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Left Column: Customer and Dress Items --}}
        <div class="col-lg-8 mb-4">
            
            {{-- Card 1: Rental Summary Details --}}
            <div class="card shadow-sm border-0 mb-4 rounded-3 overflow-hidden">
                <div class="card-header py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h3 class="card-title text-primary mb-0 font-weight-bold d-flex align-items-center">
                        <i class="la la-file-text me-2 fs-3"></i> Rental Details
                    </h3>
                    
                    {{-- Status Badge --}}
                    <div>
                        @php
                            $statusClass = match ($entry->status) {
                                \App\Enums\RentalStatus::Pending, 'pending' => 'bg-info-lt',
                                \App\Enums\RentalStatus::OnGoing, 'ongoing' => 'bg-warning-lt',
                                \App\Enums\RentalStatus::Returned, 'returned' => 'bg-success-lt',
                                \App\Enums\RentalStatus::Cancelled, 'cancelled' => 'bg-danger-lt',
                                default => 'bg-secondary-lt',
                            };
                        @endphp
                        <span class="badge {{ $statusClass }} text-uppercase font-weight-semibold px-3 py-1-5 fs-6 shadow-xs">
                            {{ is_string($entry->status) ? $entry->status : $entry->status->name }}
                        </span>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row g-4">
                        {{-- Customer Info --}}
                        <div class="col-md-6 border-end-md">
                            <h5 class="text-muted text-uppercase small font-weight-bold tracking-wider mb-3">Customer Information</h5>
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                                    <i class="la la-user fs-3"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-1">{{ $entry->customer->name }}</h4>
                                    <p class="text-muted mb-0 small"><i class="la la-phone me-1"></i> {{ $entry->customer->phone }}</p>
                                </div>
                            </div>
                            @if($entry->customer->address)
                                <div class="p-3 rounded border border-muted shadow-xs">
                                    <span class="text-muted small d-block mb-1 font-weight-semibold"><i class="la la-map-marker me-1"></i> Delivery Address</span>
                                    <p class="mb-0 small">{{ $entry->customer->address }}</p>
                                </div>
                            @endif
                        </div>

                        {{-- Dates & Rental ID Info --}}
                        <div class="col-md-6">
                            <h5 class="text-muted text-uppercase small font-weight-bold tracking-wider mb-3">Rental Status Dates</h5>
                            
                            <table class="table table-borderless align-middle mb-0 small">
                                <tr>
                                    <td class="text-muted ps-0 py-2">Invoice Code</td>
                                    <td class="fw-bold py-2">#RENT-{{ str_pad($entry->id, 5, '0', STR_PAD_LEFT) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted ps-0 py-2">Rental Date</td>
                                    <td class="fw-bold py-2">
                                        <i class="la la-calendar-plus text-success me-1"></i>
                                        {{ $entry->rental_date ? (is_string($entry->rental_date) ? \Carbon\Carbon::parse($entry->rental_date)->format('M d, Y') : $entry->rental_date->format('M d, Y')) : '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted ps-0 py-2">Expected Return</td>
                                    <td class="fw-bold py-2">
                                        <i class="la la-calendar-check text-warning me-1"></i>
                                        {{ $entry->return_date ? (is_string($entry->return_date) ? \Carbon\Carbon::parse($entry->return_date)->format('M d, Y') : $entry->return_date->format('M d, Y')) : '-' }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Rental Notes --}}
                    @if($entry->notes)
                        <div class="mt-4 pt-3 border-top">
                            <h5 class="text-muted text-uppercase small font-weight-bold tracking-wider mb-2">Rental Notes / Observations</h5>
                            <textarea class="form-control" disabled>{{ trim($entry->notes) }}</textarea>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Card 2: Rented Dresses List --}}
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header py-3 border-bottom">
                    <h3 class="card-title text-primary mb-0 font-weight-bold d-flex align-items-center">
                        <i class="la la-tshirt me-2 fs-3"></i> Rented Dresses
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 60%;" class="ps-4">Dress Item</th>
                                    <th style="width: 40%;" class="text-end pe-4">Rental Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($entry->details as $detail)
                                    @php $dress = $detail->dress; @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                {{-- Thumbnail --}}
                                                <div class="dress-thumbnail-container me-3 rounded border bg-light d-flex align-items-center justify-content-center overflow-hidden shadow-xs" style="width: 60px; height: 60px; flex-shrink: 0;">
                                                    @if($dress->image)
                                                        <img src="{{ \Storage::url($dress->image) }}" class="img-fluid" style="object-fit: cover; width: 100%; height: 100%;">
                                                    @else
                                                        <i class="la la-image text-muted" style="font-size: 1.8rem;"></i>
                                                    @endif
                                                </div>
                                                
                                                {{-- Information --}}
                                                <div>
                                                    <h5 class="fw-bold mb-1">{{ $dress->name }}</h5>
                                                    <div>
                                                        <span class="badge bg-secondary text-white font-monospace small me-1">{{ $dress->code }}</span>
                                                        <span class="badge bg-blue text-white text-uppercase small">Size {{ $dress->size }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4 fw-bold fs-5">
                                            Rp {{ number_format($detail->price, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- Right Column: Invoice Receipt & Summary --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 sticky-top rounded-3 overflow-hidden" style="top: 20px; z-index: 10;">
                <div class="card-header py-3 border-bottom bg-primary text-white">
                    <h3 class="card-title text-white mb-0 font-weight-bold d-flex align-items-center">
                        <i class="la la-calculator me-2 fs-3"></i> Billing Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Dress Items</span>
                        <span class="fw-bold text-dark fs-5">{{ $entry->details->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal Price</span>
                        <span class="fw-bold text-dark">Rp {{ number_format($entry->total_price, 0, ',', '.') }}</span>
                    </div>
                    
                    <hr class="my-3 opacity-50">
                    
                    <div class="mb-4">
                        <span class="text-muted d-block mb-1 small text-uppercase font-weight-bold tracking-wider">Total Payment</span>
                        <span class="d-block fw-bold text-success fs-1 mb-0">
                            Rp {{ number_format($entry->total_price, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-grid gap-2 d-print-none">
                        <a href="{{ url($crud->route) }}" class="btn btn-outline-secondary py-2 font-weight-semibold rounded-2">
                            Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-soft {
        background-color: #fafbfc;
    }
    .dress-thumbnail-container {
        border-color: var(--tblr-border-color) !important;
    }
    .py-1-5 {
        padding-top: 0.35rem;
        padding-bottom: 0.35rem;
    }
    .py-2-5 {
        padding-top: 0.65rem;
        padding-bottom: 0.65rem;
    }
    .font-weight-semibold {
        font-weight: 600;
    }
    
    @media (min-width: 768px) {
        .border-end-md {
            border-end: 1px solid var(--tblr-border-color);
            border-right: 1px solid var(--tblr-border-color);
        }
    }
    
    /* Print optimizations */
    @media print {
        body {
            background: #fff !important;
            color: #000 !important;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
        .table-dark {
            background-color: #eee !important;
            color: #000 !important;
        }
        .table-dark th {
            color: #000 !important;
            border-bottom: 2px solid #000 !important;
        }
        .badge {
            border: 1px solid #000 !important;
            color: #000 !important;
            background: none !important;
        }
    }
</style>
@endsection
