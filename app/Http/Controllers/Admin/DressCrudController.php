<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\DressRequest;
use App\Models\Category;
use App\Models\Dress;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class DressCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class DressCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        CRUD::setModel(Dress::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/dress');
        CRUD::setEntityNameStrings('dress', 'dresses');
    }

    protected function setupListOperation()
    {
        CRUD::addColumn([
            'name' => 'name',
            'type' => 'view',
            'view' => 'crud::chips.dress'
        ]);
        CRUD::addColumn([
            'name' => 'price',
            'type' => 'number',
            'prefix' => 'Rp ',
            'decimals' => 0,
            'label' => 'Rent Price / Day'
        ]);
        CRUD::addColumn([
            'name' => 'description',
            'type' => 'text'
        ]);
    }

    protected function setupShowOperation() 
    {
        CRUD::column('image')->type('image')->prefix('storage/')->width('200')->height('auto');
        CRUD::setFromDB();
        $this->crud->setShowView('vendor.backpack.crud.dress_show');
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(DressRequest::class);
        
        CRUD::field('name');
        CRUD::field('description');
        CRUD::field('code')
            ->type('hidden');
        CRUD::field('image')
            ->type('upload')
            ->withFiles();
        CRUD::field('stock')
            ->type('number');
        CRUD::field('price')
            ->type('number')
            ->attributes(['step' => '0.01', 'min' => '0'])
            ->prefix('Rp')
            ->label('Daily Rental Price');
        CRUD::field([
            'name' => 'size',
            'type' => 'enum',
            'label' => 'Size'
        ]);
        CRUD::field('categories')
            ->type('select_multiple')
            ->label('Category')
            ->model(Category::class)
            ->entity('categories')
            ->attribute('name')
            ->pivot(true);
    }


    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();

        CRUD::field('code')->attributes(['readonly' => 'readonly']);
        CRUD::field('stock')->attributes(['readonly' => 'readonly']);
    }
}