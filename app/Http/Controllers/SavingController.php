<?php
namespace App\Http\Controllers;
use App\Models\Saving;
use Illuminate\Http\Request;
use App\Http\Requests\SavingRequest;

class SavingController extends Controller {
    public function index(){
        $savings = Saving::where('user_id', auth()->id())->paginate(15);
        return view('savings.index', compact('savings'));
    }

    public function create(){
        return view('savings.index', ['savings' => new Saving()]);
    }

    public function store(SavingRequest $request){
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        Saving::create($data);
        return back()->with('success','Saving goal added');
    }

    public function edit(Saving $saving){
        if($saving->user_id != auth()->id()) abort(403);
        return view('savings.index', compact('saving'));
    }

    public function update(SavingRequest $request, Saving $saving){
        if($saving->user_id != auth()->id()) abort(403);
        $saving->update($request->validated());
        return back()->with('success','Updated');
    }

    public function destroy(Saving $saving){
        if($saving->user_id != auth()->id()) abort(403);
        $saving->delete();
        return back()->with('success','Deleted');
    }
}
