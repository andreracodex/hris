<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PostController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();


        $data_table = Post::all();
        if ($request->ajax())
        {

            return DataTables::of($data_table)
                ->addIndexColumn()
                ->editColumn('title', function (Post $post) {
                    return $post->title;
                })
                ->editColumn('slug', function (Post $post) {
                    return $post->slug;
                })
                ->editColumn('post', function (Post $post) {
                    return $post->post;
                })
                ->editColumn('post_url', function (Post $post) {
                    return $post->post_url;
                })
                ->editColumn('images_url', function (Post $post) {
                    return $post->images_url;
                })
                ->addColumn('action', function (Post $post) {
                    return "
                    <a href=". route('department.edit', $post->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }


        return view('layouts.backend.pages.hrd.post.post', compact('data', 'profile', 'dept'));
    }

    public function create(){

    }

    public function edit(){

    }

    public function store(){

    }
}
