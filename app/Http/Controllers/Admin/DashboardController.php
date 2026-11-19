<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Services\VisitLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(VisitLog $visits): View
    {
        return view('admin.dashboard', [
            ...$visits->report(),
            'services' => Service::query()->count(),
            'projects' => Project::query()->count(),
            'experiences' => Experience::query()->count(),
            'posts' => Post::query()->count(),
            'unread' => ContactMessage::query()->whereNull('read_at')->count(),
        ]);
    }
}
