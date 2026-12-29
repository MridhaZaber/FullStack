<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class BlogController extends Controller
{
   //blog caategory api start 
   public function ApiBlogCat()
    {
        $category = BlogCategory::latest()->get();
        return $category;
    }   
   //blog category api end    

   //blog post api start 
//    public function ApiAllBlog()
//     {
//         $blogpost = BlogCategory::latest()->get();
//         return $blogpost;
//     } 
    public function ApiAllBlog(){
        $blogposts=BlogPost::with('blog')->latest()->get();
        $response=$blogposts->map(function ($post){
            return[
                'id'=>$post->id,
                'post_title'=>$post->post_title,
                'post_slug'=>$post->post_slug,
                'image'=>$post->image,
                'long_descp'=>$post->long_descp,
                'created_at'=>$post->created_at,
                'updated_at'=>$post->updated_at,
                'category_name'=>$post->blog? $post->blog->blog_category :null,
            ];
        });
        return response()->json($response);
    }//end method

    public function ApiAllBlogSlug($slug){

    $blogpost=BlogPost::with('blog')->where('post_slug',$slug)->first();
    if(!$blogpost){
        return response()->json(['error'=>'Blogpost not found'],404);
    }
    $response=[
        'id'=>$blogpost->id,
                'post_title'=>$blogpost->post_title,
                'post_slug'=>$blogpost->post_slug,
                'image'=>$blogpost->image,
                'long_descp'=>$blogpost->long_descp,
                'created_at'=>$blogpost->created_at,
                'updated_at'=>$blogpost->updated_at,
                'category_name'=>$blogpost->blog? $blogpost->blog->blog_category :null,

    ];


    return response()->json($response);

    }//End Method


   //blog post api end    

public function BlogCategory()
    {
        $category = BlogCategory::latest()->get();
        return view('backend.blog.blog_category', compact('category'));
    }

    //End Method

    public function BlogCategoryStore(Request $request)
    {
        $request->validate([
            'blog_category' => 'required|unique:blog_categories,blog_category|max:255',
        ], [
            'blog_category.required' => 'Please enter category name!',
            'blog_category.unique' => 'This category already exists!',
        ]);
        BlogCategory::create([
            'blog_category' => $request->blog_category,
            'slug' => strtolower(str_replace(' ', '-', $request->blog_category)),


        ]);
        $notification = array(
            'message' => 'BlogCategory inserted Successsfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
    //End Method

    public function EditBlogCategpry($id)
    {

        $categoris = BlogCategory::findOrFail($id);
        return response()->json($categoris);
    } //End Method

    public function BlogCategoryUpdate(Request $request)
    {
        $cat_id = $request->cat_id;
        $category = BlogCategory::findOrFail($cat_id);

        $category->update([
           'blog_category' => $request->blog_category,
            'slug' => strtolower(str_replace(' ', '-', $request->blog_category)),
            

        ]);
        $notification = array(
            'message' => 'BlogCategory Updated Successsfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
     public function DeleteBloCategory(string $id){
         $category = BlogCategory::findOrFail($id);
         $category->delete();
         $notification = array(
            'message' => 'Blog Category Deleted Successsfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);

    } 
    //End Method

    // All Method for blog post

    public function AllBlogPost(){
        $blogpost=BlogPost::latest()->get();
        return view('backend.blog.all_blog_post',compact('blogpost'));
    }
    //end method


    public function AddBlogPost(){
        $blogcat=BlogCategory::latest()->get();
        return view('backend.blog.add_blog_post',compact('blogcat'));
    }
    public function StoreBlogPost(Request $request)
    {
        

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->decode($image);;
            $img->resize(688, 436)->save(public_path('upload/blog/' . $name_gen));
            $save_url = 'upload/blog/' . $name_gen;

            BlogPost::create([
                'post_title' => $request->post_title,
                'post_slug' => strtolower(str_replace(' ', '-', $request->post_title)),
                'blogcat_id' => $request->blogcat_id,
                'long_descp' => $request->long_descp,
                
                'image' => $save_url,
            ]);
            $notification = array(
                'message' => 'Blog Post inserted Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('all.blog.post')->with($notification);
        }
    }
    //end method

    public function EditBlogPost(string $id){
        $blogcat=BlogCategory::latest()->get();
        $post=BlogPost::findOrFail($id);
        return view('backend.blog.edit_blog_post',compact('blogcat','post'));
    }

      public function UpdateBlogPost(Request $request)
    {
        $blog_id=$request->id;
        
        $blogpost = BlogPost::findOrfail($blog_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->decode($image);;
            $img->resize(688, 436)->save(public_path('upload/blog/' . $name_gen));
            $save_url = 'upload/blog/' . $name_gen;

            if (file_exists(public_path($blogpost->image))) {

                @unlink(public_path($blogpost->image));
            }

            $blogpost->update([
                'post_title' => $request->post_title,
                'post_slug' => strtolower(str_replace(' ', '-', $request->post_title)),
                'blogcat_id' => $request->blogcat_id,
                'long_descp' => $request->long_descp,
                
                'image' => $save_url,
            ]);
            $notification = array(
                'message' => 'Blog Post Update with image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('all.blog.post')->with($notification);
        } else {
            $blogpost->update([
               'post_title' => $request->post_title,
                'post_slug' => strtolower(str_replace(' ', '-', $request->post_title)),
                'blogcat_id' => $request->blogcat_id,
                'long_descp' => $request->long_descp,

            ]);
            $notification = array(
                'message' => 'Blog Post Update without image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('all.blog.post')->with($notification);
        }
    }

    public function DeleteBlogPost(string $id){
        $item=BlogPost::findOrFail($id);
        $img=$item->image;
        unlink($img);

        BlogPost::findOrFail($id)->delete();
         $notification = array(
                'message' => 'Blog deleted Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('all.blog.post')->with($notification);

    }


    
}
