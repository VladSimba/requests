<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RepairRequest;

class RequestController extends Controller
{
    public function create()
    {
        return view('requests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_name' => 'required|string',
            'phone' => 'required|string',
            'address' => 'required|string',
            'problem_text' => 'required|string',
        ]);

        RepairRequest::create($data);
        return redirect()->back()->with('success', 'Заявка создана');
    }
}
