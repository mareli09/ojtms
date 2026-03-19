<?php

namespace App\Http\Controllers;

use App\Models\CMSSetting;
use App\Models\Announcement;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $cms = [
            'about' => CMSSetting::get('about', 'The OJT Monitoring System (OJTMS) is committed to fostering meaningful partnerships between educational institutions, companies, and students through comprehensive on-the-job training management, real-time monitoring, and intelligent analytics.'),
            'mission' => CMSSetting::get('mission', 'To empower students and educators through an intelligent, integrated platform that monitors OJT progress, ensures quality internship experiences, and facilitates meaningful skill development.'),
            'vision' => CMSSetting::get('vision', 'A comprehensive platform leveraging AI and data analytics to create transparent, measurable, and transformative internship experiences that bridge academia and industry.'),
            'contact_email' => CMSSetting::get('contact_email', 'ojtms@example.edu.ph'),
            'contact_phone' => CMSSetting::get('contact_phone', '+63 900 000 0000'),
            'contact_address' => CMSSetting::get('contact_address', 'Sample City, Philippines'),
        ];

        $announcements = Announcement::active()->latest()->take(3)->get();

        return view('landing', compact('cms', 'announcements'));
    }
}
