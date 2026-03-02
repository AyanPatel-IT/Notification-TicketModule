<?php

namespace App\Http\Controllers;

use App\Models\NotificationModel;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function noti()
    {
        $notis = NotificationModel::with('user')->where('user_id', auth()->user()->id)->get();
        // $users=User::all();
        return view('listings.notifications', compact('notis'));
    }


    public function destroy(NotificationModel $notification)
    {
        $notification->delete();
        return redirect('/notification')->with('error', 'Notification deleted successfully');
    }

    public function markRead(NotificationModel $notification)
    {
        $notification->update(['is_read' => true]);
        return redirect('/notification');
    }

    public function markAllRead(NotificationModel $notification)
    {
        $notification->where('user_id', auth()->user()->id)->update(['is_read' => true]);
        return redirect('/notification');
    }

    public function countNotification()
    {
        // $noti=::all();
        $readNotiCount= NotificationModel::where('user_id',auth()->user()->id)->where('is_read',false)->count();
        dd($readNotiCount);
        // $notification->where('user_id', auth()->user()->id)->update(['is_read' => true]);
        // return redirect('/notification');
    }
}
