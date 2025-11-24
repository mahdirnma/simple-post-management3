<?php

namespace App\Services;

use App\Models\Tag;

class TagService
{
    public function allTags()
    {
        return app(TryService::class)(function (){
            return Tag::where('is_active',1)->get();
        });
    }

    public function addTag($request)
    {
        return app(TryService::class)(function () use ($request){
            return Tag::create($request);
        });
    }

    public function showTag(Tag $Tag)
    {
        return app(TryService::class)(function () use ($Tag){
            return $Tag;
        });
    }
    public function updateTag($request,$Tag){
        return app(TryService::class)(function () use ($request,$Tag){
            $Tag->update($request);
            return $Tag;
        });
    }
    public function deleteTag($Tag){
        return app(TryService::class)(function () use ($Tag){
            $Tag->update(['is_active'=>0]);
        });
    }

}
