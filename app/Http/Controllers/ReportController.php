<?php

namespace App\Http\Controllers;

use App\Models\SleepJournal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        // Get sleep journals for reports with search
        $journals = SleepJournal::with('user')
            ->when($search, function ($query, $search) {
                return $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereDate('sleep_date', 'like', "%{$search}%");
            })
            ->orderBy('sleep_date', 'desc')
            ->paginate(30);
        
        // Calculate statistics
        $totalJournals = SleepJournal::count();
        $avgDuration = SleepJournal::avg('duration_minutes');
        $totalHours = SleepJournal::sum('duration_minutes') / 60;
        
        return view('reports.index', compact('journals', 'totalJournals', 'avgDuration', 'totalHours', 'search'));
    }
}
