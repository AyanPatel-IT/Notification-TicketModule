<?php

namespace App\Http\Controllers;

use App\Jobs\TicketCreatedJob;
use App\Models\NotificationModel;
use App\Models\NotificationTemplate;
use App\Models\TicketModel;
use App\Models\User;
use Illuminate\Http\Request;
use App\Constants\Constants;

class TicketController extends Controller
{
    public function index()
    {
        // dd(auth()->user()->role);
        // $user = TicketModel::with('user')->get();
        $role = auth()->user()->role;
        // dd($role);
        if ($role != 'admin') {
            $tickets = TicketModel::with('user')->where('user_id', auth()->user()->id)->filter(request(['search']))->latest()->paginate(4);
        } else {
            $tickets = TicketModel::with('user')->filter(request(['search']))->latest()->paginate(4);
        }
        return view('homepage', compact('tickets'));
    }

    public function create()
    {

        return view('listings.create');
    }
    public function show(TicketModel $tickets)
    {

        $ticket = $tickets;
        $user = TicketModel::with('user')->get();
        return view('listings.show', compact('user', 'ticket'));
    }

    public function store(Request $request)
    {
        $formFields = $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);

        if ($request->hasFile('ss')) {
            $formFields['ss'] = $request->file('ss')->store('logos', 'public');
        }

        // $formFields['user_id'] = auth()->id();
        $formFields['priority'] = 'Medium';
        $formFields['status'] = 'Open';
        // $formFields['user_id'] = 'NA';


        $tickets = TicketModel::create($formFields);

        // dispatch(new TicketCreatedJob(
        //     ticketId:$tickets->id,
        //     user_Id:$tickets->user_id
        // ));

        return redirect('/')->with('message', 'Ticket created successfully');
    }

    public function edit(TicketModel $tickets)
    {
        $users = User::all();
        return view('listings.edit', compact('users', 'tickets'));
    }
    public function update(TicketModel $tickets)
    {
        $formFields = request()->validate([
            'priority' => 'required',
            'status' => 'required',
            'user_id' => 'required',

        ]);

        $assignUserChanged = $tickets->user_id != request('user_id');
        $wasAlreadySolved = $tickets->status == 'Solved';
        $justResolved = !$wasAlreadySolved && request('status') == 'Solved';

        $alreadyHighPriority = $tickets->status == 'High';
        $justMadeHighPriority = !$alreadyHighPriority && request('priority') == 'High';

        $tickets->update($formFields);

        if ($assignUserChanged) {
            $this->sendNotification($tickets->id, $tickets->user_id, Constants::TICKET_ASSIGNED);
        }
        if ($justResolved) {
            $this->sendNotification($tickets->id, $tickets->user_id, Constants::TICKET_RESOLVED);
        }
        if ($justMadeHighPriority) {
            $this->sendNotification($tickets->id, $tickets->user_id, Constants::TICKET_PRIORITY);
        }

        return redirect('/')->with('message', 'Ticket Updated successfully');
    }

    public function sendNotification($ticketId, $user_id, $type)
    {
        dispatch(new TicketCreatedJob(
            ticketId: $ticketId,
            user_Id: $user_id,
            type: $type,
        ));
    }
    public function destroy(TicketModel $tickets)
    {
        $tickets->delete();
        return redirect('/')->with('error', 'Ticket Deleted successfully');
    }
}
