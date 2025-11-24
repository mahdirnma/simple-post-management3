<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function allCategories()
    {
        return app(TryService::class)(function (){
            return Category::where('is_active',1)->get();
        });
    }

    public function addCategory($request)
    {
        return app(TryService::class)(function () use ($request){
            return Category::create($request);
        });
    }

    public function showCategory(Category $category)
    {
        return app(TryService::class)(function () use ($category){
            return $category;
        });
    }
    public function updateCategory($category,$request){

    }
    public function deleteCategory($category){}
}
