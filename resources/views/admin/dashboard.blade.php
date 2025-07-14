@extends('layout.app')

@section('title', 'Tips')

@section('content')

    <!-- Dashboard Content -->
    <div class="main-content">
        <div class="row g-4 mb-4">

            <!-- Total Users Card -->
            <div class="col-md-4">
                <div class="card shadow-sm p-3 bg-gradient text-white gg" style="background: #007bff;">
                    <div class="d-flex align-items-center">
                        <div class="icon-container me-3">
                            <i class="fas fa-users fa-3x"></i>
                        </div>
                        <div>
                            <h5>Total Users</h5>
                            <p class="fs-3 fw-bold">{{ $totalUsers }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Players Card -->
            <div class="col-md-4">
                <div class="card shadow-sm p-3 bg-gradient text-white gg" style="background: #28a745;">
                    <div class="d-flex align-items-center">
                        <div class="icon-container me-3">
                            <i class="fas fa-gamepad fa-3x"></i>
                        </div>
                        <div>
                            <h5>Active Players</h5>
                            <p class="fs-3 fw-bold">{{ $activePlayers }}</p>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Game Progress Card -->
            <div class="col-md-4">
                <div class="card shadow-sm p-3 bg-gradient text-white gg" style="background: #ffc107;">
                    <div class="d-flex align-items-center">
                        <div class="icon-container me-3">
                            <i class="fas fa-trophy fa-3x"></i>
                        </div>
                        <div>
                            <h5>Game Progress</h5>
                            <p class="fs-3 fw-bold">{{ $gameProgress }}%</p>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar" role="progressbar" style="width: {{ $gameProgress }}%;"
                                    aria-valuenow="{{ $gameProgress }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>


<!-- Recent Activity Card -->
<div class="card shadow-sm p-4">
    <h5 class="mb-3 fw-bold"><i class="fas fa-clock me-2"></i>Recent Activity</h5>
    <ul class="list-group list-group-flush">
        @forelse($activities as $activity)
            <li class="list-group-item px-0 py-3">
                <div class="d-flex align-items-start">
                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; font-size: 18px;">
                        {{ strtoupper(substr($activity->user_name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold text-dark">
                            {{ $activity->user_name }}
                            <span class="text-muted small">unlocked</span>
                            <span class="badge bg-secondary">{{ ucfirst($activity->category) }}</span>
                            <span class="text-muted">Level</span>
                            <span class="fw-bold">{{ $activity->level }}</span>
                        </div>
                        <div class="mt-1 text-muted small">
                            ⭐ Stars: <strong>{{ $activity->stars }}</strong> &nbsp;
                            🏆 Points: <strong>{{ $activity->points }}</strong>
                        </div>
                        <div class="mt-1 text-muted small">
                            <i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                        </div>
                    </div>
                </div>
            </li>
        @empty
            <li class="list-group-item text-center text-muted">No recent activities yet.</li>
        @endforelse
    </ul>
</div>


    </div>

@endsection
