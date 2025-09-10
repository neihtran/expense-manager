<?php
namespace App\Http\Controllers;
use App\Models\Expense;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller {
    public function index(Request $request){
        $user = $request->user();

        // totals for month
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $monthlyTotal = Expense::where('user_id',$user->id)
            ->whereBetween('spent_at',[$start,$end])
            ->sum('amount');

        // group by category
        $byCategory = Expense::where('user_id',$user->id)
            ->select('category_id', DB::raw('sum(amount) as total'))
            ->groupBy('category_id')
            ->with('category')
            ->get();

        // monthly trend (last 6 months)
        $months = collect();
        $monthlyData = collect();
        for($i=5;$i>=0;$i--){
            $m = Carbon::now()->subMonths($i);
            $label = $m->format('Y-m');
            $months->push($label);
            $sum = Expense::where('user_id',$user->id)
                ->whereYear('spent_at',$m->year)
                ->whereMonth('spent_at',$m->month)
                ->sum('amount');
            $monthlyData->push($sum);
        }

        return view('dashboard', [
            'monthlyTotal' => $monthlyTotal,
            'byCategory' => $byCategory,
            'months' => $months,
            'monthlyData' => $monthlyData
        ]);
    }
}
