<?php

namespace App\Services;

use App\Models\Post;

class PostService
{
    public function allPosts()
    {
        return app(TryService::class)(function (){
            return Post::where('is_active',1)->get();
        });
    }

    public function addPost($request)
    {
        return app(TryService::class)(function () use ($request){
            return Post::create($request);
        });
    }

    public function showPost(Post $Post)
    {
        return app(TryService::class)(function () use ($Post){
            return $Post;
        });
    }
    public function updatePost($request,$Post){
        return app(TryService::class)(function () use ($request,$Post){
            $Post->update($request);
            return $Post;
        });
    }
    public function deletePost($Post){
        return app(TryService::class)(function () use ($Post){
            $Post->update(['is_active'=>0]);
        });
    }

}
