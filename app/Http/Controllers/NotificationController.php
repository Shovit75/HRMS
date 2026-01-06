<?php

namespace App\Http\Controllers;

use App\DataTables\NotificationsDataTable;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{

    public function index(NotificationsDataTable $dataTable){
        return $dataTable->render('backend.notifications.index');
    }

    public function read($id){
        try{
            DB::beginTransaction();
            $notification = Notification::findOrFail($id);
            $notification->update([
                'is_read' => true,
            ]);
            DB::commit();
            return redirect()->route('notifications.index');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error($e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while reading the notification.');
        }
    }

    public function view($id){
        $notification = Notification::findOrFail($id);
        return view('backend.notifications.view', compact('notification'));
    }

}
