<?php

namespace App\Http\Controllers;

use App\Models\CMSSetting;
use App\Models\Announcement;
use Illuminate\Http\Request;

class CMSController extends Controller
{
    public function index()
    {
        $cms = [
            'about' => CMSSetting::get('about'),
            'mission' => CMSSetting::get('mission'),
            'vision' => CMSSetting::get('vision'),
            'contact_email' => CMSSetting::get('contact_email'),
            'contact_phone' => CMSSetting::get('contact_phone'),
            'contact_address' => CMSSetting::get('contact_address'),
        ];

        return view('admin.cms.index', compact('cms'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'about' => 'required|string|min:10',
            'mission' => 'required|string|min:10',
            'vision' => 'required|string|min:10',
            'contact_email' => 'required|email',
            'contact_phone' => 'required|string',
            'contact_address' => 'required|string',
        ]);

        foreach ($request->all() as $key => $value) {
            CMSSetting::set($key, $value);
        }

        return back()->with('success', 'CMS settings updated successfully.');
    }

    public function announcements()
    {
        $announcements = Announcement::latest()->paginate(15);
        return view('admin.cms.announcements', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
        ]);

        Announcement::create($request->only(['title', 'content']));

        return back()->with('success', 'Announcement posted successfully.');
    }

    public function destroyAnnouncement(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Announcement deleted successfully.');
    }

    public function toggleAnnouncement(Announcement $announcement)
    {
        $announcement->update(['is_active' => !$announcement->is_active]);
        return back()->with('success', 'Announcement ' . ($announcement->is_active ? 'activated' : 'deactivated') . '.');
    }
}
