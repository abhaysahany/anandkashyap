<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseDetail;
use App\Models\ClientDetail;
use App\Models\ContactMessage;
use App\Models\PaymentDetail;
use App\Models\TaskDetail;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();
        $month = now()->month;
        $year = now()->year;

        $stats = [
            'tot_client' => ClientDetail::count(),
            'tot_act_client' => ClientDetail::where('status', 'Active')->count(),
            'tot_cases' => CaseDetail::count(),
            'tot_open_cases' => CaseDetail::where('case_status', 'Open')->count(),
            'today_msg' => ContactMessage::whereDate('date', $today)->count(),
            'new_msg' => ContactMessage::where('status', 'New')->count(),
            'tot_msg' => ContactMessage::count(),
            'today_task' => TaskDetail::whereDate('due_date', $today)->count(),
            'upcoming_task' => TaskDetail::whereDate('due_date', '>', $today)->count(),
            'pending_task' => TaskDetail::whereNotNull('due_date')->where('due_date', '>', '1900-01-01')->whereDate('due_date', '<', $today)->where('status', 'open')->count(),
            'finish_task' => TaskDetail::where('status', 'closed')->count(),
            'month_fee' => (float) PaymentDetail::whereMonth('date', $month)->whereYear('date', $year)->sum('amount_fee'),
            'tot_fee' => (float) PaymentDetail::sum('amount_fee'),
            'month_pay' => (float) PaymentDetail::whereMonth('date', $month)->whereYear('date', $year)->sum('amount_received'),
            'tot_pay' => (float) PaymentDetail::sum('amount_received'),
        ];

        $recentCases = CaseDetail::latest('id')->limit(10)->get();
        $todayTasks = TaskDetail::whereDate('due_date', $today)->latest('id')->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'recentCases', 'todayTasks'));
    }
}
