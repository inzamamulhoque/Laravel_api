<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index (Request $request)
    {
        return response ()->json([
          'Students'=> Student::get ()
    ]);
    }

    public function store(Request $request) 
    {
          $post = new Post;
          $post->title = $request->title;
          $post->description = $request->description;

          $post->save();
          return response ()->json([
            'message' => 'Post Created',
            'status' => 'success',
            'data' => $post 
          ]); 

    }
     public function show (Student $post)
     {

     } 

     public function update(Request $request) 
    {
          $post = new Post;
          $post->title = $request->title;
          $post->description = $request->description;

          $post->save();

          return response ()->json( [
            'message' => 'Post Updated',
            'status' => 'success',
            'data' => $post 
          ]); 

    }

    public function destroy(Post $post) 
    {
          $post->delete();
          return response ()->json([
            'message' => 'Post deleted',
            'status' => 'success'
             ]); 

    }
}
