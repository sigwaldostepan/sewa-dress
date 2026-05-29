@extends(backpack_view('blank'))

@php
    $defaultBreadcrumbs = [
        trans('backpack::crud.admin') => url(config('backpack.base.route_prefix'), 'dashboard'),
        $crud->entity_name_plural => url($crud->route),
        trans('backpack::crud.add') => false,
    ];

    $breadcrumbs = $breadcrumbs ?? $defaultBreadcrumbs;
@endphp

@section('header')
    <div class="container-fluid d-flex justify-content-between my-3">
        <section class="header-operation animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
            <h1 class="text-capitalize mb-0" bp-section="page-heading">
                {!! $crud->getHeading() ?? $crud->entity_name_plural !!}
            </h1>
            <p class="ms-2 ml-2 mb-0" bp-section="page-subheading-back-button">
                <small>
                    <a href="{{ url($crud->route) }}" class="font-sm text-secondary">
                        <i class="la la-angle-double-left"></i> {{ trans('backpack::crud.back_to_all') }} <span>{{ $crud->entity_name_plural }}</span>
                    </a>
                </small>
            </p>
        </section>
    </div>
@endsection

@section('content')
<div class="container-fluid">
    <form method="POST" 
      action="{{ isset($entry) ? url($crud->route.'/'.$entry->getKey()) : url($crud->route) }}" 
      class="needs-validation" 
      id="rental-create-form" 
      novalidate>
        @csrf
        @if(isset($entry))
            @method('PUT')
        @endif

        @if(isset($entry))
            <input type="hidden" name="id" value="{{ $entry->getKey() }}">
        @endif

        <div class="row">
            {{-- Left Column: Rental Details & Dress Items --}}
            <div class="col-lg-8 mb-4">
                
                {{-- Card 1: Customer & Status --}}
                <div class="card shadow-sm border-0 mb-4 rounded-3 overflow-hidden">
                    <div class="card-header py-3 border-bottom">
                        <h3 class="card-title text-primary mb-0 font-weight-bold d-flex align-items-center">
                            <i class="la la-file-text me-2 fs-3"></i> Rental Information
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            {{-- Customer Select --}}
                            <div class="col-md-6 mb-3">
                                <label for="customer_id" class="form-label font-weight-semibold">Customer <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="la la-user text-white text-opacity-75"></i></span>
                                    <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                                        <option value="" disabled selected>-- Select Customer --</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}" {{ old('customer_id', $entry->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->name }} ({{ $customer->phone }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('customer_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text mt-1 small">
                                    Can't find customer? <a href="{{ url(config('backpack.base.route_prefix') . '/customer/create') }}" target="_blank" class="text-primary font-weight-bold text-decoration-none">Add Customer <i class="la la-external-link-alt small"></i></a>
                                </div>
                            </div>

                            {{-- Rental Status --}}
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label font-weight-semibold">Rental Status <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="la la-info-circle text-white text-opacity-75"></i></span>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                        @foreach(\App\Enums\RentalStatus::cases() as $status)
                                            <option value="{{ $status->value }}" {{ old('status', $entry->status->value ?? $entry->status ?? \App\Enums\RentalStatus::OnGoing->value) == $status->value ? 'selected' : '' }}>
                                                {{ ucfirst($status->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Rental Date --}}
                            <div class="col-md-6 mb-3">
                                <label for="rental_date" class="form-label font-weight-semibold">Rental Date <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="la la-calendar-plus text-white text-opacity-75"></i></span>
                                    <input type="date" name="rental_date" id="rental_date" class="form-control @error('rental_date') is-invalid @enderror" value="{{ old('rental_date', isset($entry) && $entry->rental_date ? (is_string($entry->rental_date) ? $entry->rental_date : $entry->rental_date->format('Y-m-d')) : date('Y-m-d')) }}" required>
                                    @error('rental_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Return Date --}}
                            <div class="col-md-6 mb-3">
                                <label for="return_date" class="form-label font-weight-semibold">Expected Return Date</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="la la-calendar-check text-white text-opacity-75"></i></span>
                                    <input type="date" name="return_date" id="return_date" class="form-control @error('return_date') is-invalid @enderror" value="{{ old('return_date', isset($entry) && $entry->return_date ? (is_string($entry->return_date) ? $entry->return_date : $entry->return_date->format('Y-m-d')) : '') }}">
                                    @error('return_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Notes --}}
                        <div class="mb-0">
                            <label for="notes" class="form-label font-weight-semibold">Notes</label>
                            <textarea name="notes" id="notes" rows="2" class="form-control @error('notes') is-invalid @enderror" placeholder="Write any specific rental requests or observations here...">{{ old('notes', $entry->notes ?? '') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Card 2: Dress Items Selection --}}
                <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                    <div class="card-header py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h3 class="card-title text-primary mb-0 font-weight-bold d-flex align-items-center">
                            <i class="la la-tshirt me-2 fs-3"></i> Dresses to Rent
                        </h3>
                        <button type="button" id="btn-add-item" class="btn btn-primary btn-sm rounded-pill px-3 font-weight-semibold d-flex align-items-center shadow-sm">
                            <i class="la la-plus me-1"></i> Add Dress
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="items-table">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 55%;" class="ps-4">Dress Item <span class="text-danger">*</span></th>
                                        <th style="width: 33%;">Rental Price (Rp) <span class="text-danger">*</span></th>
                                        <th style="width: 12%;" class="text-center pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="items-container">
                                    {{-- Dynamic rows will be inserted here --}}
                                </tbody>
                            </table>
                        </div>
                        
                        <div id="no-items-warning" class="text-center py-5 text-muted d-none">
                            <i class="la la-tshirt la-3x mb-2 text-warning opacity-50"></i>
                            <p class="mb-0 font-weight-semibold">No dresses have been added to this rental yet.</p>
                            <p class="small text-muted mb-0">Click the "Add Dress" button to select dresses.</p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Right Column: Sticky Summary & Submit --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 sticky-top rounded-3 overflow-hidden" style="top: 20px; z-index: 10;">
                    <div class="card-header py-3 border-bottom">
                        <h3 class="card-title text-primary mb-0 font-weight-bold d-flex align-items-center">
                            <i class="la la-calculator me-2 fs-3"></i> Summary Invoice
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Dress Count</span>
                            <span class="font-weight-bold fs-4 text-dark" id="summary-total-items">0</span>
                        </div>
                        <hr class="my-3 opacity-50">
                        <div class="mb-4">
                            <span class="text-muted d-block mb-1 small text-uppercase font-weight-bold tracking-wider">Estimated Total</span>
                            <span class="d-block font-weight-bold text-success fs-1 mb-0" id="summary-total-price">Rp 0</span>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success py-2-5 font-weight-bold text-white shadow-xs rounded-2">
                                <i class="la la-save me-1 fs-5"></i> Save Rental Transaction
                            </button>
                            <a href="{{ url($crud->route) }}" class="btn btn-outline-secondary py-2 font-weight-semibold rounded-2">
                                {{ trans('backpack::crud.cancel') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Pass dresses data to Javascript safely --}}
<script>
    window.existingItems = {!! isset($entry) ? json_encode($entry->details->map(function($detail) {
        return [
            'dress_id' => $detail->dress_id,
            'price' => (float)$detail->price,
        ];
    })) : '[]' !!};

    window.availableDresses = {!! json_encode($dresses->map(function($dress) {
        return [
            'id' => $dress->id,
            'name' => $dress->name,
            'code' => $dress->code,
            'size' => $dress->size,
            'price' => (float)$dress->price,
            'image_url' => $dress->image ? \Storage::url($dress->image) : null,
        ];
    })) !!};
</script>

<style>
    .bg-light-soft {
        background-color: #fafbfc;
    }
    .dress-thumbnail-container {
        transition: transform 0.2s ease, border-color 0.2s ease;
        border-color: var(--tblr-secondary-color) !important;
    }
    .dress-thumbnail-container:hover {
        transform: scale(1.05);
        border-color: var(--tblr-secondary-color) !important;
    }
    .py-2-5 {
        padding-top: 0.65rem;
        padding-bottom: 0.65rem;
    }
    .font-weight-semibold {
        font-weight: 600;
    }
</style>

<script>
let rowIndex = 0;

document.addEventListener('DOMContentLoaded', function() {
    const itemsContainer = document.getElementById('items-container');
    const btnAddItem = document.getElementById('btn-add-item');
    const form = document.getElementById('rental-create-form');

    // Add initial row on load
    // Render existing items or a single empty row on page load
    if (window.existingItems && window.existingItems.length > 0) {
        window.existingItems.forEach(item => {
            addItemRow(item.dress_id, item.price);
        });
        // Manually trigger options disablement state & calculations
        updateDressesOptionsState();
        calculateTotals();
    } else {
        addItemRow();
    }


    // Event listener for adding items
    btnAddItem.addEventListener('click', function() {
        addItemRow();
    });

    // Remove row event listener
    itemsContainer.addEventListener('click', function(e) {
        const btnRemove = e.target.closest('.btn-remove-row');
        if (btnRemove) {
            const row = btnRemove.closest('.item-row');
            row.style.opacity = '0';
            row.style.transform = 'translateX(20px)';
            setTimeout(() => {
                row.remove();
                updateDressesOptionsState();
                calculateTotals();
                checkEmptyState();
            }, 200);
        }
    });

    // Dynamic selection & price change handler
    itemsContainer.addEventListener('change', function(e) {
        if (e.target.classList.contains('select-dress')) {
            const row = e.target.closest('.item-row');
            const dressId = parseInt(e.target.value);
            const dress = window.availableDresses.find(d => d.id === dressId);

            if (dress) {
                // Populate thumbnail image
                const thumbContainer = row.querySelector('.dress-thumbnail-container');
                const thumbnail = row.querySelector('.dress-thumbnail');
                const placeholder = row.querySelector('.dress-placeholder');

                if (dress.image_url) {
                    thumbnail.src = dress.image_url;
                    thumbnail.classList.remove('d-none');
                    placeholder.classList.add('d-none');
                } else {
                    thumbnail.classList.add('d-none');
                    placeholder.classList.remove('d-none');
                }

                // Show and populate badges
                const badges = row.querySelector('.dress-info-badge');
                const codeBadge = row.querySelector('.dress-code-badge');
                const sizeBadge = row.querySelector('.dress-size-badge');

                codeBadge.textContent = dress.code;
                sizeBadge.textContent = 'Size ' + dress.size;
                badges.classList.remove('d-none');

                // Populate Price field
                const priceInput = row.querySelector('.item-price');
                priceInput.value = dress.price.toFixed(2);
                
                // Trigger transition
                priceInput.style.backgroundColor = '#e8f0fe';
                setTimeout(() => {
                    priceInput.style.backgroundColor = '';
                }, 400);

                updateDressesOptionsState();
                calculateTotals();
            }
        }
    });

    // Manual price input changes updates summary
    itemsContainer.addEventListener('input', function(e) {
        if (e.target.classList.contains('item-price')) {
            calculateTotals();
        }
    });

    // Form client-side validation
    form.addEventListener('submit', function(e) {
        const rows = itemsContainer.querySelectorAll('.item-row');
        if (rows.length === 0) {
            e.preventDefault();
            e.stopPropagation();
            new Noty({
                type: 'error',
                text: 'Please add at least one dress to the rental.'
            }).show();
            return;
        }

        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            new Noty({
                type: 'error',
                text: 'Please fill in all required fields.'
            }).show();
        }
        form.classList.add('was-validated');
    });
});

/**
 * Dynamically add a dress row to the table
 */
function addItemRow(selectedDressId = null, price = null) {
    const itemsContainer = document.getElementById('items-container');
    
    // Generate dress selection options
    let optionsHtml = '';
    window.availableDresses.forEach(dress => {
        const isSelected = selectedDressId == dress.id ? 'selected' : '';
        optionsHtml += `<option value="${dress.id}" ${isSelected}>${dress.name} (${dress.code})</option>`;
    });

    const rowHtml = `
        <tr class="item-row" data-row-id="${rowIndex}" style="transition: all 0.25s ease; opacity: 0; transform: translateY(-10px);">
            <td class="ps-4">
                <div class="d-flex align-items-center">
                    <div class="dress-thumbnail-container me-3 rounded border bg-light d-flex align-items-center justify-content-center overflow-hidden shadow-xs" style="width: 55px; height: 55px; flex-shrink: 0;">
                        <img src="" class="img-fluid dress-thumbnail d-none" style="object-fit: cover; width: 100%; height: 100%;">
                        <i class="la la-image text-muted dress-placeholder" style="font-size: 1.6rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <select name="items[${rowIndex}][dress_id]" class="form-select select-dress" required>
                            <option value="" disabled selected>-- Choose a Dress --</option>
                            ${optionsHtml}
                        </select>
                        <div class="dress-info-badge mt-1 d-none">
                            <span class="badge bg-secondary text-white font-monospace dress-code-badge small me-1"></span>
                            <span class="badge bg-blue text-white text-uppercase dress-size-badge small"></span>
                        </div>
                    </div>
                </div>
            </td>
            <td>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted">Rp</span>
                    <input type="number" step="0.01" name="items[${rowIndex}][price]" class="form-control item-price" value="${price !== null ? price : ''}" placeholder="0.00" min="0" required>
                </div>
            </td>
            <td class="text-center pe-4">
                <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row rounded-circle border-0 shadow-xs" style="width: 32px; height: 32px; padding: 0;">
                    <i class="la la-trash-alt" style="font-size: 1.15rem; line-height: 32px;"></i>
                </button>
            </td>
        </tr>
    `;

    itemsContainer.insertAdjacentHTML('beforeend', rowHtml);
    
    // Trigger entrance animation
    const newRow = itemsContainer.querySelector(`[data-row-id="${rowIndex}"]`);
    setTimeout(() => {
        newRow.style.opacity = '1';
        newRow.style.transform = 'translateY(0)';
    }, 50);

    rowIndex++;
    updateDressesOptionsState();
    calculateTotals();
    checkEmptyState();
}

/**
 * Manage duplicate selections by locking already selected dresses in other dropdowns
 */
function updateDressesOptionsState() {
    const selects = document.querySelectorAll('.select-dress');
    
    // Collect all selected values
    const selectedIds = Array.from(selects)
        .map(select => select.value)
        .filter(val => val !== "");

    selects.forEach(select => {
        const currentValue = select.value;
        const options = select.querySelectorAll('option');

        options.forEach(option => {
            if (option.value === "" || option.value === currentValue) {
                option.disabled = false;
                return;
            }
            // Disable option if it is selected in another row
            option.disabled = selectedIds.includes(option.value);
        });
    });
}

/**
 * Perform dynamic client-side summation and update Summary details
 */
function calculateTotals() {
    const priceInputs = document.querySelectorAll('.item-price');
    let total = 0;
    let count = 0;

    priceInputs.forEach(input => {
        const val = parseFloat(input.value);
        if (!isNaN(val)) {
            total += val;
            count++;
        }
    });

    const summaryCount = document.getElementById('summary-total-items');
    const summaryPrice = document.getElementById('summary-total-price');

    summaryCount.textContent = count;
    summaryPrice.textContent = 'Rp ' + total.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
    
    // Subtle visual heartbeat to indicate summary has updated
    summaryPrice.style.transform = 'scale(1.05)';
    summaryPrice.style.transition = 'transform 0.1s ease';
    setTimeout(() => {
        summaryPrice.style.transform = 'scale(1)';
    }, 100);
}

/**
 * Check if the table is completely empty, showing warning if necessary
 */
function checkEmptyState() {
    const rows = document.querySelectorAll('.item-row');
    const warning = document.getElementById('no-items-warning');
    const table = document.getElementById('items-table');

    if (rows.length === 0) {
        warning.classList.remove('d-none');
        table.classList.add('d-none');
    } else {
        warning.classList.add('d-none');
        table.classList.remove('d-none');
    }
}
</script>
@endsection