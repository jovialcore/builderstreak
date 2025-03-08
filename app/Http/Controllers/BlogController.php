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
            // $allBlogPost =   $this->blogService->getAllBlogPost();

            return view('Blog.index');

        } catch (\Throwable $th) {
            throw $th;
            return redirect()->back()->with('error', 'Something went wrong. Please try again');
        }
    }


    public function viewPost(Request $request)
    {

        try {
            $blogPost =   $this->blogService->getBlogPost($request);

            return view('blog.view', compact('blogPost'));

        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again');
        }
    }
}
