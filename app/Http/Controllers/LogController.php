<?php

namespace App\Http\Controllers;

use App\Models\PostActivityLog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index()
    {
        $logs = PostActivityLog::query()
            ->with([
                'post:id,title,slug',
                'actor:id,name',
            ])
            ->latest('created_at')
            ->take(100)
            ->get()
            ->map(fn (PostActivityLog $log) => [
                'id' => $log->id,
                'action' => $log->action,
                'payload' => $log->payload,
                'created_at' => optional($log->created_at)->toIso8601String(),
                'post' => $log->post
                    ? [
                        'id' => $log->post->id,
                        'title' => $log->post->title,
                        'slug' => $log->post->slug,
                    ]
                    : null,
                'actor' => $log->actor
                    ? [
                        'id' => $log->actor->id,
                        'name' => $log->actor->name,
                    ]
                    : null,
            ]);

        return inertia('logs/LogActivity', [
            'logs' => $logs,
        ]);
    }
}
