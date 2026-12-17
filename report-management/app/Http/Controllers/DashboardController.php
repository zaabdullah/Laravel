<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $reports = Report::query();

        if (! $request->user()->isReviewer()) {
            $reports->where('created_by', $request->user()->id);
        } elseif (! $request->user()->isAdmin()) {
            $reports->where('status', '!=', Report::STATUS_DRAFT);
        }

        $counts = [];
        foreach ([
            Report::STATUS_DRAFT,
            Report::STATUS_SUBMITTED,
            Report::STATUS_RETURNED,
            Report::STATUS_APPROVED,
        ] as $status) {
            $counts[$status] = (clone $reports)->where('status', $status)->count();
        }

        $recentReports = (clone $reports)
            ->with('creator')
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard', compact('counts', 'recentReports'));
    }
}
