<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\CategoryRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class CategoryCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class CategoryCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        CRUD::setModel(\App\Models\Category::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/category');
        CRUD::setEntityNameStrings('category', 'categories');
    }

    protected function setupListOperation()
    {
        CRUD::addColumn([
            'name' =>'name',
            'type' => 'text',
            'label' => 'Name',
        ]);
        CRUD::addColumn([
            'name' => 'slug',
            'type' => 'text',
            'label' => 'Slug',
        ]);
        CRUD::addColumn([
            'name' => 'dresses',
            'type' => 'relationship_count',
            'label' => 'Assigned Dresses',
        ]);
    }

    public function setupShowOperation() 
    {
        $this->crud->setShowView('vendor.backpack.crud.category_show');
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(CategoryRequest::class);
        CRUD::setFromDb(); // set fields from db columns.
        CRUD::field('slug')
            ->type('slug');
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }
}