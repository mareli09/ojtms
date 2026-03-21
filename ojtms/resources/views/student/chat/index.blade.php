@extends('layouts.app')

@section('title', 'AI Assistant')

@section('sidebar')
    <a href="/student/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/student/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/student/dtr" class="nav-link"><i class="bi bi-calendar-check"></i> DTR Records</a>
    <a href="/student/calendar" class="nav-link"><i class="bi bi-calendar"></i> My Calendar</a>
    <a href="/student/incidents" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/student/reflections" class="nav-link"><i class="bi bi-chat-left"></i> Reflections</a>
    <a href="/student/chat" class="nav-link active"><i class="bi bi-robot"></i> AI Assistant</a>
    <hr class="my-2">
    <a href="/student/submissions/register" class="nav-link"><i class="bi bi-form-check"></i> Submissions</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-robot"></i> AI Assistant</h2>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">OJT Assistant Chatbot</div>
                <div class="card-body" style="height: 400px; overflow-y: auto; background: #f8f9fa;">
                    <div class="mb-3 p-3 bg-white rounded">
                        <strong>Assistant:</strong> How can I help you with your OJT today?
                    </div>
                </div>

                <div class="card-footer">
                    <form action="/student/chat" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="question" class="form-control" placeholder="Ask me about OJT requirements, documents, or deadlines..." required>
                            <button class="btn btn-primary" type="submit">Send</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">Common Questions</div>
                <div class="card-body">
                    <p><a href="#" class="btn btn-sm btn-outline-primary">What are the requirements for OJT?</a></p>
                    <p><a href="#" class="btn btn-sm btn-outline-primary">What documents am I missing?</a></p>
                    <p><a href="#" class="btn btn-sm btn-outline-primary">How do I process MOA?</a></p>
                    <p><a href="#" class="btn btn-sm btn-outline-primary">What should I do if I have an incident?</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
