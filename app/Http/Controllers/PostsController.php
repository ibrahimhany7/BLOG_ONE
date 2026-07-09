<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    public function index(){
        $allposts=Post::all();
        return view('posts.index',['posts'=> $allposts]);
    }

public function index2(Request $request)
{
    $search = $request->search;

    if ($search) {
        $allposts = Post::where('title', 'like', '%' . $search . '%')->get();
    } else {
        $allposts = Post::all();
    }

    return view('posts.index2', ['posts' => $allposts]);
}

    public function show(Post $id){


    // if(is_null($id)){
    //     return to_route('posts.index');
    // }
        return view ('posts.show',['post'=>$id]);
    }

    public function create(){
        $users=User::all();
        return view('posts.create', ['users' => $users]);
    }

    public function store(){
        //1- receive the post data from the form
        //2- store the post in database
        //3- return to the posts list page

    $data=request()->all();
    // $title=request()->title;
    // return $title;
    // $post=new Post();
    // $post->title=$data['title'];
    // $post->description=$data['description'];
    // $post->save();
Post::create([
    'title'=>$data['title'],
    'description'=>$data['description'],
    'user_id'=>$data['post_creator']
]);

    return to_route('posts.index');
    }

    public function edit(Post $id){

$user=User::all();

        return view('posts.edit',['users'=>$user,'post'=>$id]);
    }

    public function update($id){
        //1-revieve the post from database
        //2- update the post in database
        //3- return to the post details page

        $data=Post::find($id);
        $data->update([
            'title'=>request()->title,
            'description'=>request()->description,
            'user_id'=>request()->post_creator,
        ]);
        
                return to_route('posts.show',$id);

    }

    public function destroy($id){
     
    // 1-delete the post from database
// 2- return to the posts list page
$dt=Post::find($id);
$dt->delete();
        return to_route('posts.index');
    }
}
