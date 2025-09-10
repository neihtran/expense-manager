<?php
namespace App\Http\Controllers;
use App\Models\Expense;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\ExpenseRequest;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller {
    public function index(Request $request){
        $user = $request->user();
        $q = Expense::with('category')->where('user_id',$user->id);
        if($request->filled('from')){
            $q->whereDate('spent_at','>=',$request->from);
        }
        if($request->filled('to')){
            $q->whereDate('spent_at','<=',$request->to);
        }
        $expenses = $q->orderBy('spent_at','desc')->paginate(15);
        return view('expenses.index',compact('expenses'));
    }

    public function create(){
        $categories = Category::where(function($q){
            $q->where('is_default',1)->orWhereNull('user_id');
        })->orWhere('user_id', auth()->id())->get();
        return view('expenses.form', ['expense' => new Expense(), 'categories'=>$categories]);
    }

    public function store(ExpenseRequest $request){
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        if($request->hasFile('attachment')){
            $path = $request->file('attachment')->store('attachments','public');
            $data['attachment'] = $path;
        }
        Expense::create($data);
        return redirect()->route('expenses.index')->with('success','Expense added.');
    }

    public function edit(Expense $expense){
        $this->authorizeAction($expense);
        $categories = Category::where('user_id', auth()->id())->orWhere('is_default',1)->get();
        return view('expenses.form', compact('expense','categories'));
    }

    public function update(ExpenseRequest $request, Expense $expense){
        $this->authorizeAction($expense);
        $data = $request->validated();
        if($request->hasFile('attachment')){
            if($expense->attachment) Storage::disk('public')->delete($expense->attachment);
            $data['attachment'] = $request->file('attachment')->store('attachments','public');
        }
        $expense->update($data);
        return redirect()->route('expenses.index')->with('success','Updated.');
    }

    public function destroy(Expense $expense){
        $this->authorizeAction($expense);
        if($expense->attachment) Storage::disk('public')->delete($expense->attachment);
        $expense->delete();
        return back()->with('success','Deleted.');
    }

    protected function authorizeAction(Expense $expense){
        if($expense->user_id != auth()->id() && !auth()->user()->role === 'admin'){
            abort(403);
        }
    }

    // export CSV
    public function exportCsv(Request $request){
        $user = $request->user();
        $expenses = Expense::where('user_id',$user->id)->orderBy('spent_at','desc')->get();
        $filename = 'expenses_'.date('Ymd_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        $callback = function() use ($expenses){
            $out = fopen('php://output','w');
            fputcsv($out, ['ID','Amount','Category','Description','Spent At']);
            foreach($expenses as $e){
                fputcsv($out, [$e->id, $e->amount, optional($e->category)->name, $e->description, $e->spent_at->toDateString()]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }
}
