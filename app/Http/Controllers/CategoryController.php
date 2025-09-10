<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller {
    public function index(){
        $categories = Category::where(function($q){
            $q->whereNull('user_id')->orWhere('user_id', auth()->id());
        })->paginate(20);
        return view('categories.index', compact('categories'));
    }

    public function create(){
        return view('categories.form', ['category' => new Category()]);
    }

    public function store(CategoryRequest $request){
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        Category::create($data);
        return redirect()->route('categories.index')->with('success','Category created');
    }

    public function edit(Category $category){
        if($category->user_id && $category->user_id != auth()->id()) abort(403);
        return view('categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category){
        if($category->user_id && $category->user_id != auth()->id()) abort(403);
        $category->update($request->validated());
        return redirect()->route('categories.index')->with('success','Updated');
    }

    public function destroy(Category $category){
        if($category->user_id && $category->user_id != auth()->id()) abort(403);
        $category->delete();
        return back()->with('success','Deleted');
    }
}
