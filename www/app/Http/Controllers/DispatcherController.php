<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RepairRequest;
use App\Models\User;

class DispatcherController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = RepairRequest::query();
        if ($status) $query->where('status', $status);
        $requests = $query->with('assignedTo')->get();
        $masters = User::where('role', 'master')->get();
        return view('dispatcher.index', compact('requests', 'masters'));
    }

    public function assignMaster(Request $request, RepairRequest $repairRequest)
    {
        $repairRequest->assigned_to = $request->master_id;
        $repairRequest->status = 'assigned';
        $repairRequest->save();
        return redirect()->back()->with('success', 'Мастер назначен');
    }

    public function cancelRequest(RepairRequest $repairRequest)
    {
        $repairRequest->status = 'canceled';
        $repairRequest->save();
        return redirect()->back()->with('success', 'Заявка отменена');
    }
}
