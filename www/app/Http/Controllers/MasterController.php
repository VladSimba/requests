<?php

namespace App\Http\Controllers;

use App\Models\RepairRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterController extends Controller
{
    public function index()
    {
        $masterId = 2; // Здесь можно заменить на ID текущего мастера
        $requests = RepairRequest::where('assigned_to', $masterId)
            ->whereIn('status', ['assigned', 'in_progress'])
            ->get();
        return view('master.index', compact('requests'));
    }

    public function take(Request $request, RepairRequest $repairRequest)
    {
        $masterId = $request->input('master_id');
        $updated = DB::table('repair_requests')
            ->where('id', $repairRequest->id)
            ->where('status', 'assigned')
            ->update([
                'status' => 'in_progress',
                'assigned_to' => $masterId
            ]);
        if ($updated) {
            return "Заявка взята в работу";
        }
        return response("Заявка уже занята", 409);
    }

    public function finish(RepairRequest $repairRequest)
    {
        $repairRequest->status = 'done';
        $repairRequest->save();
        return redirect()->back();
    }
}
