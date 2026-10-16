<?php

namespace App\Http\Controllers;

use App\Models\ScanHistory;
use Illuminate\Http\Request;

class ScanHistoryController extends Controller
{
    public function index(Request $request)
    {
        $scans = ScanHistory::where(
            'account_id',
            (string) $request->user()->id
        )
            ->orderBy('created_at', 'desc')
            ->get();

        return view('history', compact('scans'));
    }

    public function show(Request $request, string $id)
    {
        $scan = ScanHistory::where(
            'account_id',
            (string) $request->user()->id
        )
            ->findOrFail($id);

        return view('history-show', compact('scan'));
    }
}
