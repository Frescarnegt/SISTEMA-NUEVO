<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\Notification;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class NotificationController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:notifications.show')->only(['index', 'show']);
        $this->middleware('can:notifications.create')->only(['create', 'store']);
        $this->middleware('can:notifications.edit')->only(['edit', 'update']);
        $this->middleware('can:notifications.delete')->only('destroy');
    }

    /**
     * Display a listing of the Notification.
     */
    public function index(Request $request)
    {
        return view('admin.notifications.index');
    }

    /**
     * Show the form for creating a new Notification.
     */
    public function create()
    {
        return view('admin.notifications.create');
    }

    /**
     * Store a newly created Notification in storage.
     */
    public function store(CreateNotificationRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var Notification $notification */
            $notification = Notification::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Notification::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Notification saved successfully.');

        return redirect(route('notifications.index'));
    }

    /**
     * Display the specified Notification.
     */
    public function show($id)
    {
        /** @var Notification $notification */
        $notification = Notification::find($id);

        if (empty($notification)) {
            Flash::error('Notification not found');

            return redirect(route('notifications.index'));
        }

        return view('admin.notifications.show')->with('notification', $notification);
    }

    /**
     * Show the form for editing the specified Notification.
     */
    public function edit($id)
    {
        /** @var Notification $notification */
        $notification = Notification::find($id);

        if (empty($notification)) {
            Flash::error('Notification not found');

            return redirect(route('notifications.index'));
        }

        return view('admin.notifications.edit')->with('notification', $notification);
    }

    /**
     * Update the specified Notification in storage.
     */
    public function update($id, UpdateNotificationRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Notification $notification */
            $notification = Notification::find($id);

            if (empty($notification)) {
            Flash::error('Notification not found');

            return redirect(route('notifications.index'));
        }

            $notification->fill($request->all());
            $notification->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Notification::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Notification updated successfully.');

        return redirect(route('notifications.index'));
    }

    /**
     * Remove the specified Notification from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var Notification $notification */
            $notification = Notification::find($id);

            if (empty($notification)) {
            Flash::error('Notification not found');

            return redirect(route('notifications.index'));
        }

            $notification->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Notification::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Notification deleted successfully.');

        return redirect(route('notifications.index'));
    }
}
