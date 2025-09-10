<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Expense;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {
    public function __construct(){
        $this->middleware(['auth','role:admin']);
    }

    public function index(){
        $totalUsers = User::count();
        $totalExpenseMonth = Expense::whereMonth('expense_date', date('m'))->sum('amount');
        $totalExpenseYear = Expense::whereYear('expense_date', date('Y'))->sum('amount');

        $topUsers = Expense::select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->orderByDesc('total')
                    ->take(10)
                    ->with('user')
                    ->get();

        $topCategories = Expense::select('category_id', DB::raw('SUM(amount) as total'))
                        ->groupBy('category_id')
                        ->orderByDesc('total')
                        ->take(10)
                        ->with('category')
                        ->get();

        return view('admin.dashboard', compact('totalUsers','totalExpenseMonth','totalExpenseYear','topUsers','topCategories'));
    }
}
