<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'reportable_id' => 'required|integer',
            'reportable_type' => 'required|string',
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        $exists = \App\Models\Report::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->where('reportable_id', $validated['reportable_id'])
            ->where('reportable_type', $validated['reportable_type'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'You have already reported this content.');
        }

        \App\Models\Report::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'reportable_id' => $validated['reportable_id'],
            'reportable_type' => $validated['reportable_type'],
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
        ]);

        return back()->with('success', 'Report submitted successfully. Our team will review it.');
    }
}
