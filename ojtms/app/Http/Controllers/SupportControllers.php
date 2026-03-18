<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index() { return view('documents.index'); }
    public function create() { return view('documents.create'); }
    public function store(Request $request) { return back(); }
    public function edit($id) { return view('documents.edit'); }
    public function update(Request $request, $id) { return back(); }
}

class DTRController extends Controller
{
    public function index() { return view('dtr.index'); }
    public function create() { return view('dtr.create'); }
    public function store(Request $request) { return back(); }
}

class CalendarController extends Controller
{
    public function index() { return view('calendar.index'); }
    public function create() { return view('calendar.create'); }
    public function store(Request $request) { return back(); }
}

class IncidentController extends Controller
{
    public function index() { return view('incidents.index'); }
    public function create() { return view('incidents.create'); }
    public function store(Request $request) { return back(); }
    public function edit($id) { return view('incidents.edit'); }
    public function update(Request $request, $id) { return back(); }
}

class ReflectionController extends Controller
{
    public function index() { return view('reflections.index'); }
    public function create() { return view('reflections.create'); }
    public function store(Request $request) { return back(); }
}

class AIChatController extends Controller
{
    public function show() { return view('chat.index'); }
    public function ask(Request $request) { return back(); }
}

class AnalyticsController extends Controller
{
    public function index() { return view('analytics.index'); }
}
