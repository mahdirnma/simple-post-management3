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
}
