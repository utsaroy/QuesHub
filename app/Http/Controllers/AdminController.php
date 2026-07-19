<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function reports()
    {
        $reports = \App\Models\Report::with(['reporter', 'reportable'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);
            
        return view('admin.reports', compact('reports'));
    }

    public function dismissReport(\App\Models\Report $report)
    {
        $report->update(['status' => 'dismissed']);
        return back()->with('success', 'Report dismissed.');
    }

    public function resolveReport(\App\Models\Report $report)
    {
        // Delete the reported content
        if ($report->reportable) {
            // Since polymorphic relations don't cascade natively, delete votes first
            if (method_exists($report->reportable, 'votes')) {
                $report->reportable->votes()->delete();
            }
            $report->reportable->delete();
        }

        $report->update(['status' => 'resolved']);
        return back()->with('success', 'Content deleted and report resolved.');
    }
}
