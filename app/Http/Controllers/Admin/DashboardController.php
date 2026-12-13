<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'postsCount' => Post::count(),
            'publishedPostsCount' => Post::where('status', Post::STATUS_PUBLISHED)->count(),
            'draftPostsCount' => Post::where('status', Post::STATUS_DRAFT)->count(),
            'upcomingEventsCount' => Event::upcoming()->count(),
            'studyProgramsCount' => StudyProgram::count(),
            'usersCount' => User::count(),
            'latestPosts' => Post::query()->with('user')->latest()->take(5)->get(),
        ]);
    }
}
