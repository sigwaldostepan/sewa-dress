<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RentalStatus;
use App\Http\Requests\RentalRequest;
use App\Models\Customer;
use App\Models\Dress;
use App\Models\Rental;
use App\Models\RentalDetail;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Backpack\CRUD\app\Library\Widget;
use Illuminate\Support\Facades\DB;
use Prologue\Alerts\Facades\Alert;

/**
 * Class RentalCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class RentalCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        CRUD::setModel(Rental::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/rental');
        CRUD::setEntityNameStrings('rental', 'rentals');
    }

    protected function setupListOperation()
    {
        CRUD::column('customer.name')
            ->label('Customer');
        CRUD::column('rental_date')
            ->label('Rental Date');
        CRUD::column('return_date')
            ->label('Expected Return Date');
        CRUD::column('status')
            ->type('enum')
            ->wrapper([
                'class' => function ($crud, $column, $entry, $related_key) {
                    return match ($entry->status) {
                        RentalStatus::Pending, 'pending' => 'badge bg-info-lt text-uppercase font-weight-semibold px-2.5 py-1',
                        RentalStatus::OnGoing, 'ongoing' => 'badge bg-warning-lt text-uppercase font-weight-semibold px-2.5 py-1',
                        RentalStatus::Returned, 'returned' => 'badge bg-success-lt text-uppercase font-weight-semibold px-2.5 py-1',
                        RentalStatus::Cancelled, 'cancelled' => 'badge bg-danger-lt text-uppercase font-weight-semibold px-2.5 py-1',
                        default => 'badge bg-secondary-lt text-uppercase font-weight-semibold px-2.5 py-1',
                    };
                }
            ]);
        CRUD::column('total_price')
            ->type('number')
            ->prefix('Rp. ');
    }

    protected function setupShowOperation() {
        $this->crud->setShowView('vendor.backpack.crud.show_rental');
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(RentalRequest::class);
        
        $this->crud->setCreateView('vendor.backpack.crud.rental_form');
        
        $this->data['customers'] = Customer::orderBy('name')->get();
        $this->data['dresses'] = Dress::where('stock', '>', 0)->orderBy('name')->get();
    }
    
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
        $this->crud->setEditView('vendor.backpack.crud.rental_form');
    }

    public function store()
    {
        $this->crud->hasAccessOrFail('create');

        // execute the FormRequest validation
        $request = $this->crud->validateRequest();

        // start transaction
        DB::beginTransaction();
        try {
            $items = $request->input('items', []);
            $totalPrice = collect($items)->sum('price');

            // Create rental
            $rental = Rental::create([
                'customer_id' => $request->input('customer_id'),
                'rental_date' => $request->input('rental_date'),
                'return_date' => $request->input('return_date'),
                'status'      => $request->input('status'),
                'notes'       => $request->input('notes'),
                'total_price' => $totalPrice,
            ]);

            // Create rental details
            foreach ($items as $item) {
                $rental->details()->create([
                    'rental_id' => $rental->id,
                    'dress_id'  => $item['dress_id'],
                    'price'     => $item['price'],
                ]);
            }

            // decrement dress stock, if the rental status is ['ongoing', 'pending']
            if (in_array($rental->status, [RentalStatus::OnGoing, RentalStatus::Pending])) {
                $rental->load('details.dress');
                foreach ($rental->details as $detail) {
                    $detail->dress?->decrement('stock');
                }
            }

            DB::commit();

            // Show a success message
            Alert::success(trans('backpack::crud.insert_success'))->flash();

            // Save the redirect choice for next time
            $this->crud->setSaveAction();

            return $this->crud->performSaveAction($rental->getKey());
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Failed to create rental: ' . $e->getMessage())->flash();
            return redirect()->back()->withInput();
        }

    }

    public function update()
    {
        $this->crud->hasAccessOrFail('update');
        $request = $this->crud->validateRequest();

        DB::beginTransaction();
        try {
            $rental = Rental::findOrFail($request->input('id'));
            $items = $request->input('items', []);
            $totalPrice = collect($items)->sum('price');

            // update rental
            $rental->update([
                'customer_id' => $request->input('customer_id'),
                'rental_date' => $request->input('rental_date'),
                'return_date' => $request->input('return_date'),
                'status'      => $request->input('status'),
                'notes'       => $request->input('notes'),
                'total_price' => $totalPrice,
            ]);

            // update rental details
            $rental->details()->delete();
            foreach ($items as $item) {
                RentalDetail::create([
                    'rental_id' => $rental->id,
                    'dress_id' => $item['dress_id'],
                    'price' => $item['price'],
                ]);
            };

            DB::commit();
            
            Alert::success(trans('backpack::crud.update_success'))->flash();
            $this->crud->setSaveAction();
            return $this->crud->performSaveAction($rental->getKey());
        } catch (\Exception $e) {
            DB::rollBack();

            Alert::error('Failed to update rental: ' . $e->getMessage())->flash();
            return redirect()->back()->withInput();
        }
    }
}