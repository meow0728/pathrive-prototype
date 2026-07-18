<?php

/**
 * DRAFT — Person 2 preparation (Week 3). Not wired to routes.
 * Assumed models: Training (with is_public boolean — see 10-public-pages-module.md),
 * ContactMessage, Notification, User.
 * Routes are guest-accessible; POST /contact should get ->middleware('throttle:5,1').
 */

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Notification;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    public function home()
    {
        $stats = [
            'trainings'     => Training::where('is_public', true)->count(),
            'beneficiaries' => Training::where('is_public', true)->sum('target_participants'),
            'completed'     => Training::where('is_public', true)->where('status', 'Completed')->count(),
        ];

        $featured = Training::where('is_public', true)
            ->whereIn('status', ['Approved', 'Ongoing', 'Completed'])
            ->withCount('participants')
            ->latest('date_start')
            ->limit(6)
            ->get();

        return view('public.landing', compact('stats', 'featured'));
    }

    public function trainings(Request $request)
    {
        $base = Training::where('is_public', true)->withCount('participants');

        $announcements = (clone $base)
            ->whereIn('status', ['Approved', 'Ongoing'])
            ->when($request->filled('category'), fn ($q) => $q->where('area', $request->category))
            ->orderBy('date_start')
            ->get();

        $showcase = (clone $base)
            ->where('status', 'Completed')
            ->when($request->filled('category'), fn ($q) => $q->where('area', $request->category))
            ->latest('date_end')
            ->limit(6)
            ->get();

        $categories = Training::where('is_public', true)
            ->distinct()->orderBy('area')->pluck('area');

        return view('public.trainings', compact('announcements', 'showcase', 'categories'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function sendMessage(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'email'   => ['required', 'email', 'max:120'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['prohibited'], // honeypot: hidden field, bots fill it, humans never see it
        ]);

        unset($data['website']);

        $message = ContactMessage::create($data);

        foreach (User::extensionCoordinators()->where('is_active', true)->pluck('id') as $ecId) {
            Notification::create([
                'user_id' => $ecId,
                'message' => 'New contact message from '.$message->name.': '
                             .\Illuminate\Support\Str::limit($message->subject, 60),
            ]);
        }

        return back()->with('success', "Your message has been sent. We'll get back to you soon.");
    }
}
