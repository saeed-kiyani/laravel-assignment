<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();

        return view('collections', compact('posts'));
    }

    public function create()
    {
        return view('collections.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {

            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('images/collections'),
                $imageName
            );
        }

        Post::create([
            'title' => $request->title,
            'body' => $request->body,
            'image' => $imageName,
            'price' => $request->price,
            'category' => $request->category,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('collections')
            ->with('success', 'Collection added successfully!');
    }
}