<?php

namespace App\Http\Controllers;

use App\Models\SleepJournal;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SleepJournalController extends Controller
{
    /**
     * Display a listing of sleep journals.
     */
    public function index(Request $request)
    {
        $period = $request->get('period', 'daily');
        $search = $request->get('search');
        
        $journals = SleepJournal::with('user')
            ->when($search, function ($query, $search) {
                return $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest('sleep_date')
            ->paginate(10);
        
        // Statistics
        $totalEntries = SleepJournal::count();
        $avgDuration = SleepJournal::avg('duration_minutes');
        $avgDurationFormatted = $avgDuration ? floor($avgDuration / 60) . 'h ' . ($avgDuration % 60) . 'm' : '0h 0m';
        
        // Chart data based on period
        $chartData = $this->getChartData($period);
        
        return view('sleep-journal.index', compact('journals', 'period', 'search', 'totalEntries', 'avgDurationFormatted', 'chartData'));
    }

    /**
     * Show the form for creating a new sleep journal.
     */
    public function create()
    {
        $users = User::orderBy('name')->get();
        return view('sleep-journal.create', compact('users'));
    }

    /**
     * Store a newly created sleep journal in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'sleep_date' => ['required', 'date'],
            'sleep_time' => ['required', 'date_format:H:i'],
            'wake_time' => ['required', 'date_format:H:i'],
            'quality' => ['required', 'in:Poor,Fair,Good,Excellent'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Calculate duration
        $sleepDateTime = Carbon::parse($validated['sleep_date'] . ' ' . $validated['sleep_time']);
        $wakeDateTime = Carbon::parse($validated['sleep_date'] . ' ' . $validated['wake_time']);
        
        // If wake time is earlier than sleep time, assume it's next day
        if ($wakeDateTime->lessThan($sleepDateTime)) {
            $wakeDateTime->addDay();
        }
        
        $durationMinutes = $sleepDateTime->diffInMinutes($wakeDateTime);

        SleepJournal::create([
            'user_id' => $validated['user_id'],
            'sleep_date' => $validated['sleep_date'],
            'sleep_time' => $validated['sleep_time'],
            'wake_time' => $validated['wake_time'],
            'duration_minutes' => $durationMinutes,
            'quality' => $validated['quality'],
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('sleep-journal.index')->with('success', 'Jurnal tidur berhasil ditambahkan!');
    }

    /**
     * Display the specified sleep journal.
     */
    public function show(SleepJournal $sleepJournal)
    {
        $sleepJournal->load('user');
        return view('sleep-journal.show', compact('sleepJournal'));
    }

    /**
     * Show the form for editing the specified sleep journal.
     */
    public function edit(SleepJournal $sleepJournal)
    {
        $users = User::orderBy('name')->get();
        return view('sleep-journal.edit', compact('sleepJournal', 'users'));
    }

    /**
     * Update the specified sleep journal in storage.
     */
    public function update(Request $request, SleepJournal $sleepJournal)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'sleep_date' => ['required', 'date'],
            'sleep_time' => ['required', 'date_format:H:i'],
            'wake_time' => ['required', 'date_format:H:i'],
            'quality' => ['required', 'in:Poor,Fair,Good,Excellent'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Calculate duration
        $sleepDateTime = Carbon::parse($validated['sleep_date'] . ' ' . $validated['sleep_time']);
        $wakeDateTime = Carbon::parse($validated['sleep_date'] . ' ' . $validated['wake_time']);
        
        if ($wakeDateTime->lessThan($sleepDateTime)) {
            $wakeDateTime->addDay();
        }
        
        $durationMinutes = $sleepDateTime->diffInMinutes($wakeDateTime);

        $sleepJournal->update([
            'user_id' => $validated['user_id'],
            'sleep_date' => $validated['sleep_date'],
            'sleep_time' => $validated['sleep_time'],
            'wake_time' => $validated['wake_time'],
            'duration_minutes' => $durationMinutes,
            'quality' => $validated['quality'],
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('sleep-journal.index')->with('success', 'Jurnal tidur berhasil diupdate!');
    }

    /**
     * Remove the specified sleep journal from storage.
     */
    public function destroy(SleepJournal $sleepJournal)
    {
        $sleepJournal->delete();
        return redirect()->route('sleep-journal.index')->with('success', 'Jurnal tidur berhasil dihapus!');
    }

    /**
     * Get chart data based on period
     */
    private function getChartData($period)
    {
        switch ($period) {
            case 'weekly':
                return $this->getWeeklyData();
            case 'monthly':
                return $this->getMonthlyData();
            default:
                return $this->getDailyData();
        }
    }

    private function getDailyData()
    {
        $data = SleepJournal::where('sleep_date', '>=', now()->subDays(7))
            ->selectRaw('sleep_date, AVG(duration_minutes) as avg_duration')
            ->groupBy('sleep_date')
            ->orderBy('sleep_date')
            ->get();

        return $data->map(function($item) {
            return [
                'label' => Carbon::parse($item->sleep_date)->format('D'),
                'value' => round($item->avg_duration / 60, 1)
            ];
        });
    }

    private function getWeeklyData()
    {
        $data = SleepJournal::where('sleep_date', '>=', now()->subWeeks(4))
            ->selectRaw('WEEK(sleep_date) as week, AVG(duration_minutes) as avg_duration')
            ->groupBy('week')
            ->get();

        return $data->map(function($item) {
            return [
                'label' => 'Week ' . $item->week,
                'value' => round($item->avg_duration / 60, 1)
            ];
        });
    }

    private function getMonthlyData()
    {
        $data = SleepJournal::where('sleep_date', '>=', now()->subMonths(6))
            ->selectRaw('MONTH(sleep_date) as month, AVG(duration_minutes) as avg_duration')
            ->groupBy('month')
            ->get();

        return $data->map(function($item) {
            return [
                'label' => Carbon::create()->month($item->month)->format('M'),
                'value' => round($item->avg_duration / 60, 1)
            ];
        });
    }
}

