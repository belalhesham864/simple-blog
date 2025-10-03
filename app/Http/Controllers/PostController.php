<?php

namespace App\Http\Controllers;

use App\Http\Requests\poststore;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\post;

class PostController extends Controller
{
  public function index(){
    $posts=Post::all();
    return view('posts.index',compact('posts'));
  }
  public function created(){
    return view('posts.create');
  }
  public function store(poststore $request){
    
    Post::create($request->validated());

     return  redirect()->route('show')->with('success', 'post create successfully!');
  }
  public function edit($id){
         $post=DB::table('posts')->where('id',$id)->first();
        return view("posts.edit",compact('post'));
    }
    public function update(poststore $request,$id){
     $post=Post::where('id',$id)->first();

 $post->update($request->validated());
return redirect()->route('show')->with('success,the data update success');
    }
    public function delete($id){
        DB::table('posts')->where('id',$id)->delete();
        return  redirect()->route('show')->with('success', 'post deleted successfully!');
    }
    public function show($id){
        $post=DB::table('posts')->where('id',$id)->first();
        return view('posts.show',compact('post'));
    }

}
