<?php

namespace App\Http\Controllers;
use App\Http\Requests\Post\CreatePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Services\CategoryService;
use App\Services\PostService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    public function __construct(
        protected PostService $postService,
        protected CategoryService $categoryService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = $this->postService->get();

        return Inertia::render('Post/Index', ['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = $this->categoryService->get();

        return Inertia::render('Post/Create', ['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreatePostRequest $request)
    {
        $this->postService->create($request->validated());

        return redirect()->route('dashboard')->with('success', 'Berhasil menambahkan artikel');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = $this->postService->findWithCategory($id);

        return Inertia::render('Post/Show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = $this->postService->find($id);
        $categories = $this->categoryService->get();

        return Inertia::render('Post/Edit', [
            'post' => $post,
            'categories' => $categories,
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, string $id)
    {
        $this->postService->update($id, $request->validated());

        return redirect()->route('dashboard')->with('success', 'Berhasil menambahkan artikel');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->postService->delete($id);

        return redirect()->route('dashboard')->with('success', 'Berhasil menambahkan artikel');
    }

    /**
     * Show the form for search the specified resource.
     */
    public function search(Request $request)
    {
        if ($request->query('title') === '' || $request->query('title') === null) {
            $posts = null;
        } else {
            $posts = $this->postService->search($request->query('title'));
        }

        return Inertia::render('Post/Search', ['posts' => $posts]);
    }
}
