@extends('layouts.app')

@section('content')
    <h1 class="mb-4">📊 Blog Report</h1>

    <div class="row">
        <!-- Task 1 -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Posts Count (Last 30 Days)
                </div>
                <ul class="list-group list-group-flush">
                    @foreach($postsCount as $post)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            User ID: {{ $post->user_id }}
                            <span class="badge bg-primary rounded-pill">{{ $post->post_count }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Task 2 -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    Users with More than 50 Posts
                </div>
                <ul class="list-group list-group-flush">
                    @foreach($users as $user)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $user->name }}
                            <span class="badge bg-success rounded-pill">{{ $user->posts_count }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection
