@extends(backpack_view('blank'))

@php
    $breadcrumbs = [
        trans('backpack::crud.admin') => url(config('backpack.base.route_prefix'), 'dashboard'),
        'Dashboard' => false,
    ];
@endphp

@section('header')
    <div class="container-fluid d-flex justify-content-between my-3">
        <section class="header-operation animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
            <h1 class="text-capitalize mb-0" bp-section="page-heading">Dashboard</h1>
            <p class="ms-2 ml-2 mb-0">
                <small class="text-muted">Welcome, {{ backpack_auth()->user()->name }}!</small>
            </p>
        </section>
    </div>
@endsection

@section('content')
<div class="container-fluid">

    {{-- =============================== --}}
    {{-- Row 1: Summary Stats --}}
    {{-- =============================== --}}
    <div class="row row-cols-2 row-cols-md-3 g-3 mb-4">

        {{-- Active Rentals --}}
        <div class="col">
            <div class="card h-100 p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small text-uppercase fw-bold">Active Rentals</span>
                        <p class="fw-bold fs-1 lh-1 mt-1 mb-0">{{ $stats['active_rentals'] }}</p>
                        <span class="text-muted small">Ongoing & pending</span>
                    </div>
                    <div class="bg-warning-lt rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="la la-tshirt text-warning fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Revenue --}}
        <div class="col">
            <div class="card h-100 p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small text-uppercase fw-bold">Total Revenue</span>
                        <p class="fw-bold fs-4 lh-1 mt-1 mb-0 text-success">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                        <span class="text-muted small">From returned rentals</span>
                    </div>
                    <div class="bg-success-lt rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="la la-wallet text-success fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Overdue --}}
        <div class="col">
            <div class="card h-100 p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small text-uppercase fw-bold">Overdue</span>
                        <p class="fw-bold fs-1 lh-1 mt-1 mb-0 {{ $stats['overdue_rentals'] > 0 ? 'text-danger' : '' }}">{{ $stats['overdue_rentals'] }}</p>
                        <span class="text-muted small">Past return date</span>
                    </div>
                    <div class="bg-danger-lt rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="la la-exclamation-circle text-danger fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Customers --}}
        <div class="col">
            <div class="card h-100 p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small text-uppercase fw-bold">Total Customers</span>
                        <p class="fw-bold fs-1 lh-1 mt-1 mb-0">{{ $stats['total_customers'] }}</p>
                        <span class="text-muted small">Registered</span>
                    </div>
                    <div class="bg-info-lt rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="la la-users text-info fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Dresses --}}
        <div class="col">
            <div class="card h-100 p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small text-uppercase fw-bold">Total Dresses</span>
                        <p class="fw-bold fs-1 lh-1 mt-1 mb-0">{{ $stats['total_dresses'] }}</p>
                        <span class="text-muted small">Available products</span>
                    </div>
                    <div class="bg-purple-lt rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="la la-store text-purple fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Low Stock Warning --}}
        <div class="col">
            <div class="card h-100 p-3 {{ $stats['low_stock_dresses'] > 0 ? 'border-warning' : '' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small text-uppercase fw-bold">Low Stock</span>
                        <p class="fw-bold fs-1 lh-1 mt-1 mb-0 {{ $stats['low_stock_dresses'] > 0 ? 'text-warning' : '' }}">{{ $stats['low_stock_dresses'] }}</p>
                        <span class="text-muted small">Stock ≤ 2</span>
                    </div>
                    <div class="bg-orange-lt rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="la la-box-open text-orange fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- =============================== --}}
    {{-- Row 2: Recent Rentals + Top Dresses --}}
    {{-- =============================== --}}
    <div class="row g-3">

        {{-- Recent Rentals --}}
        <div class="col-lg-7">
            <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h3 class="card-title text-primary mb-0 fw-bold">
                        <i class="la la-history me-2"></i> Recent Rentals
                    </h3>
                    <a href="{{ url(config('backpack.base.route_prefix') . '/rental') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        View All
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($recentRentals->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="la la-inbox la-3x mb-2 opacity-50"></i>
                            <p class="mb-0">No transactions yet.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Customer</th>
                                        <th>Rental Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th class="pe-4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentRentals as $rental)
                                        @php
                                            $statusClass = match ($rental->status) {
                                                \App\Enums\RentalStatus::Pending => 'bg-info-lt',
                                                \App\Enums\RentalStatus::OnGoing => 'bg-warning-lt',
                                                \App\Enums\RentalStatus::Returned => 'bg-success-lt',
                                                \App\Enums\RentalStatus::Cancelled => 'bg-danger-lt',
                                                default => 'bg-secondary-lt',
                                            };
                                        @endphp
                                        <tr>
                                            <td class="ps-4 fw-semibold">{{ $rental->customer->name }}</td>
                                            <td class="text-muted small">{{ \Carbon\Carbon::parse($rental->rental_date)->format('d M Y') }}</td>
                                            <td class="fw-semibold">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                                            <td><span class="badge {{ $statusClass }} text-uppercase small">{{ $rental->status->name }}</span></td>
                                            <td class="pe-4 text-end">
                                                <a href="{{ url(config('backpack.base.route_prefix') . '/rental/' . $rental->id . '/show') }}" class="btn btn-sm btn-ghost-secondary rounded-pill">
                                                    <i class="la la-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="col-lg-5 d-flex flex-column gap-3">

            {{-- Status Breakdown --}}
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header py-3">
                    <h3 class="card-title text-primary mb-0 fw-bold">
                        <i class="la la-chart-pie me-2"></i> Status Breakdown
                    </h3>
                </div>
                <div class="card-body">
                    @php
                        $allStatuses = \App\Enums\RentalStatus::cases();
                        $totalRentals = array_sum($statusBreakdown->toArray()) ?: 1;
                        $statusColors = [
                            'pending' => 'bg-info',
                            'ongoing' => 'bg-warning',
                            'returned' => 'bg-success',
                            'cancelled' => 'bg-danger',
                        ];
                    @endphp
                    @foreach($allStatuses as $status)
                        @php
                            $count = $statusBreakdown[$status->value] ?? 0;
                            $percent = round($count / $totalRentals * 100);
                            $color = $statusColors[$status->value] ?? 'bg-secondary';
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1 small">
                                <span class="fw-semibold text-capitalize">{{ $status->name }}</span>
                                <span class="text-muted">{{ $count }} ({{ $percent }}%)</span>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 4px;">
                                <div class="progress-bar {{ $color }}" role="progressbar" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Top Rented Dresses --}}
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header py-3">
                    <h3 class="card-title text-primary mb-0 fw-bold">
                        <i class="la la-star me-2"></i> Most Rented Dresses
                    </h3>
                </div>
                <div class="card-body p-0">
                    @if($topDresses->isEmpty())
                        <p class="text-muted text-center py-4 mb-0">No data yet.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($topDresses as $i => $dress)
                                <li class="list-group-item d-flex align-items-center px-3 py-2">
                                    <span class="badge bg-secondary me-3">{{ $i + 1 }}</span>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold small">{{ $dress->name }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $dress->code }} · Size {{ $dress->size }}</div>
                                    </div>
                                    <span class="badge bg-blue-lt text-blue">{{ $dress->rental_details_count }}x rented</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
