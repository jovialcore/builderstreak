<?php

namespace App\Services\Blog;

use App\Models\Blog;


class BlogService
{

    public function getAllBlogPost()
    {
        return Blog::paginate(10);
    }


    public function getBlogPost($request)
    {

        return Blog::where('slug', $request->slug)->first();
    }
}
