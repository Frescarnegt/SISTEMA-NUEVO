<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\MenuItem;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class MenuItemController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:menuItems.show')->only(['index', 'show']);
        $this->middleware('can:menuItems.create')->only(['create', 'store']);
        $this->middleware('can:menuItems.edit')->only(['edit', 'update']);
        $this->middleware('can:menuItems.delete')->only('destroy');
    }

    /**
     * Display a listing of the MenuItem.
     */
    public function index(Request $request)
    {
        return view('admin.menu_items.index');
    }

    /**
     * Show the form for creating a new MenuItem.
     */
    public function create()
    {
        return view('admin.menu_items.create');
    }

    /**
     * Store a newly created MenuItem in storage.
     */
    public function store(CreateMenuItemRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var MenuItem $menuItem */
            $menuItem = MenuItem::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => MenuItem::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Menu Item saved successfully.');

        return redirect(route('menuItems.index'));
    }

    /**
     * Display the specified MenuItem.
     */
    public function show($id)
    {
        /** @var MenuItem $menuItem */
        $menuItem = MenuItem::find($id);

        if (empty($menuItem)) {
            Flash::error('Menu Item not found');

            return redirect(route('menuItems.index'));
        }

        return view('admin.menu_items.show')->with('menuItem', $menuItem);
    }

    /**
     * Show the form for editing the specified MenuItem.
     */
    public function edit($id)
    {
        /** @var MenuItem $menuItem */
        $menuItem = MenuItem::find($id);

        if (empty($menuItem)) {
            Flash::error('Menu Item not found');

            return redirect(route('menuItems.index'));
        }

        return view('admin.menu_items.edit')->with('menuItem', $menuItem);
    }

    /**
     * Update the specified MenuItem in storage.
     */
    public function update($id, UpdateMenuItemRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var MenuItem $menuItem */
            $menuItem = MenuItem::find($id);

            if (empty($menuItem)) {
            Flash::error('Menu Item not found');

            return redirect(route('menuItems.index'));
        }

            $menuItem->fill($request->all());
            $menuItem->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => MenuItem::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Menu Item updated successfully.');

        return redirect(route('menuItems.index'));
    }

    /**
     * Remove the specified MenuItem from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var MenuItem $menuItem */
            $menuItem = MenuItem::find($id);

            if (empty($menuItem)) {
            Flash::error('Menu Item not found');

            return redirect(route('menuItems.index'));
        }

            $menuItem->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => MenuItem::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Menu Item deleted successfully.');

        return redirect(route('menuItems.index'));
    }
}
