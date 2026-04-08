<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateMenuGroupRequest;
use App\Http\Requests\UpdateMenuGroupRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\MenuGroup;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class MenuGroupController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:menuGroups.show')->only(['index', 'show']);
        $this->middleware('can:menuGroups.create')->only(['create', 'store']);
        $this->middleware('can:menuGroups.edit')->only(['edit', 'update']);
        $this->middleware('can:menuGroups.delete')->only('destroy');
    }

    /**
     * Display a listing of the MenuGroup.
     */
    public function index(Request $request)
    {
        return view('admin.menu_groups.index');
    }

    /**
     * Show the form for creating a new MenuGroup.
     */
    public function create()
    {
        return view('admin.menu_groups.create');
    }

    /**
     * Store a newly created MenuGroup in storage.
     */
    public function store(CreateMenuGroupRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var MenuGroup $menuGroup */
            $menuGroup = MenuGroup::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => MenuGroup::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Menu Group saved successfully.');

        return redirect(route('menuGroups.index'));
    }

    /**
     * Display the specified MenuGroup.
     */
    public function show($id)
    {
        /** @var MenuGroup $menuGroup */
        $menuGroup = MenuGroup::find($id);

        if (empty($menuGroup)) {
            Flash::error('Menu Group not found');

            return redirect(route('menuGroups.index'));
        }

        return view('admin.menu_groups.show')->with('menuGroup', $menuGroup);
    }

    /**
     * Show the form for editing the specified MenuGroup.
     */
    public function edit($id)
    {
        /** @var MenuGroup $menuGroup */
        $menuGroup = MenuGroup::find($id);

        if (empty($menuGroup)) {
            Flash::error('Menu Group not found');

            return redirect(route('menuGroups.index'));
        }

        return view('admin.menu_groups.edit')->with('menuGroup', $menuGroup);
    }

    /**
     * Update the specified MenuGroup in storage.
     */
    public function update($id, UpdateMenuGroupRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var MenuGroup $menuGroup */
            $menuGroup = MenuGroup::find($id);

            if (empty($menuGroup)) {
            Flash::error('Menu Group not found');

            return redirect(route('menuGroups.index'));
        }

            $menuGroup->fill($request->all());
            $menuGroup->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => MenuGroup::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Menu Group updated successfully.');

        return redirect(route('menuGroups.index'));
    }

    /**
     * Remove the specified MenuGroup from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var MenuGroup $menuGroup */
            $menuGroup = MenuGroup::find($id);

            if (empty($menuGroup)) {
            Flash::error('Menu Group not found');

            return redirect(route('menuGroups.index'));
        }

            $menuGroup->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => MenuGroup::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Menu Group deleted successfully.');

        return redirect(route('menuGroups.index'));
    }
}
