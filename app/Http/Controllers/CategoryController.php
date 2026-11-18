<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
class CategoryController extends Controller {
    public function create() { return $this->edit(new Category); }
    public function edit(Category $category) { return view('categories.form', compact('category')); }
    public function index(){ return view('categories.list',['categories'=>Category::withCount('items')->orderBy('name')->get()]); }
    public function store(StoreCategoryRequest $request){ Category::create($request->validated()); return $this->success('Category created successfully.'); }
    public function update(UpdateCategoryRequest $request,Category $category){ $category->update($request->validated()); return $this->success('Category updated successfully.'); }
    public function destroy(Category $category){ if($category->items()->exists()) return $this->conflict('This category is in use and cannot be deleted.'); $category->delete(); return $this->success('Category deleted successfully.'); }
}
