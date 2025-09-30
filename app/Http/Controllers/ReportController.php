<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;


class ReportController extends Controller
{
    public function index()
    {
        // Task 1
        $postsCount = Post::select('user_id')
            ->selectRaw('COUNT(*) as post_count')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('user_id')
            ->get();

        // Task 2
        $users = User::withCount('posts')
            ->having('posts_count', '>', 50)
            ->get();

        return view('report', compact('postsCount', 'users'));
    }
}
