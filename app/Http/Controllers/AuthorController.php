<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class AuthorController extends Controller
{
    public function __construct(
        protected PostService $postService,
    ) {}


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = $this->postService->getByAuthor();

        return Inertia::render('Dashboard', ['posts' => $posts]);
    }

    /**
     * Display the Author's About
     */
    public function about(): Response
    {
        $profile = User::query()->firstOrFail();

        return Inertia::render('About', ['profile' => $profile]);
    }
}
