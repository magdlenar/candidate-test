@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Conflict Resolution</h2>

    <div>
        <h4>Layup: {{ $conflict['layup'] ?? '-' }}</h4>

        <div style="display:flex; gap:20px;">
            <div style="border:1px solid red; padding:10px;">
                <h5>Existing</h5>
                <p>Thickness: {{ $conflict['existing']['thickness'] ?? '-' }}</p>
                <p>Width: {{ $conflict['existing']['width'] ?? '-' }}</p>
                <p>Angle: {{ $conflict['existing']['angle'] ?? '-' }}</p>
            </div>

            <div style="border:1px solid green; padding:10px;">
                <h5>Incoming</h5>
                <p>Thickness: {{ $conflict['incoming']['thickness'] ?? '-' }}</p>
                <p>Width: {{ $conflict['incoming']['width'] ?? '-' }}</p>
                <p>Angle: {{ $conflict['incoming']['angle'] ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection