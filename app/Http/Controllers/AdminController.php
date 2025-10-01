<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FAQ;
use App\Models\Department;
use App\Models\QueryLog;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_faqs' => FAQ::count(),
            'total_departments' => Department::count(),
            'total_queries' => QueryLog::count(),
            'recent_queries' => QueryLog::with('faq', 'department')
                ->latest()
                ->limit(10)
                ->get(),
            'popular_faqs' => FAQ::withCount('queryLogs')
                ->orderBy('query_logs_count', 'desc')
                ->limit(5)
                ->get(),
            'department_stats' => Department::withCount(['faqs', 'queryLogs'])
                ->get()
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function faqs()
    {
        $faqs = FAQ::with('department')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $departments = Department::all();

        return view('admin.faqs', compact('faqs', 'departments'));
    }

    public function departments()
    {
        $departments = Department::withCount(['faqs', 'queryLogs'])
            ->orderBy('name')
            ->get();

        return view('admin.departments', compact('departments'));
    }

    public function analytics()
    {
        $analytics = [
            'daily_queries' => QueryLog::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'language_distribution' => QueryLog::selectRaw('language, COUNT(*) as count')
                ->groupBy('language')
                ->get(),
            'department_usage' => Department::withCount('queryLogs')
                ->orderBy('query_logs_count', 'desc')
                ->get(),
            'response_types' => QueryLog::selectRaw('response_type, COUNT(*) as count')
                ->groupBy('response_type')
                ->get(),
            'hourly_distribution' => QueryLog::selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy('hour')
                ->orderBy('hour')
                ->get()
        ];

        return view('admin.analytics', compact('analytics'));
    }
}
