<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Services\Blog\BlogService;
use Illuminate\Http\Request;

class BlogController extends Controller
{

    public function __construct(protected BlogService $blogService) {}


    public function allPosts()
    {
        try {
            $allBlogPost =   $this->blogService->getAllBlogPost();

            return view('Blog.index', compact('allBlogPost'));
        } catch (\Throwable $th) {
            throw $th;
            return redirect()->back()->with('error', 'Something went wrong. Please try again');
        }
    }


    public function viewPost(Request $request, Blog $post)
    {
        
        try {
            return view('Blog.view', compact('post'));

        } catch (\Throwable $th) {

            throw $th;
            return redirect()->back()->with('error', 'Something went wrong. Please try again');
        }
    }
}
