@extends('layouts.app')

@section('title', 'Intranet Guide — TeamBoard')

@section('content')
<header class="tb-page-header">
    <div>
        <h1 class="tb-page-title">Intranet Guide</h1>
        <p class="tb-muted">Find the right place for everyday staff information and updates.</p>
    </div>
</header>

<div class="tb-grid tb-grid-2">
    <section class="tb-card" aria-labelledby="directory-guide">
        <h2 id="directory-guide">People and teams</h2>
        <p>Use the staff directory to find colleagues by name, role, or department. Department pages show team contacts and related updates.</p>
        <p><a href="{{ route('employees.index') }}">Open the employee directory</a></p>
    </section>

    <section class="tb-card" aria-labelledby="notices-guide">
        <h2 id="notices-guide">Announcements</h2>
        <p>Check the notice board for current organization and department updates. Pinned notices appear first; comments support follow-up discussion.</p>
        <p><a href="{{ route('announcements.index') }}">Open the notice board</a></p>
    </section>

    <section class="tb-card" aria-labelledby="documents-guide">
        <h2 id="documents-guide">Shared documents</h2>
        <p>Use the document library for staff policies and shared files. Confirm a document's category and department before relying on it.</p>
        <p><a href="{{ route('documents.index') }}">Open shared documents</a></p>
    </section>

    <section class="tb-card" aria-labelledby="account-guide">
        <h2 id="account-guide">Account and security</h2>
        <p>Sign out on shared devices, keep your password private, and report suspicious links or unexpected access to the intranet administrator.</p>
    </section>
</div>
@endsection