@extends('layouts.material')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="mb-0"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h2>
                    <p class="mb-0 opacity-75">Welcome back, {{ $loggedInUser->name }}!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="stats-number">{{ $totalUsers }}</div>
                    <div class="stats-label">Total Users</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body">
                    <div class="stats-number">24</div>
                    <div class="stats-label">Active Sessions</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body">
                    <div class="stats-number">156</div>
                    <div class="stats-label">Page Views</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body">
                    <div class="stats-number">89%</div>
                    <div class="stats-label">System Health</div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Details and Charts Row -->
    <div class="row">
        <!-- User Details Card -->
        <div class="col-xl-4 col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Logged-in User Details</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-user fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">{{ $loggedInUser->name }}</h6>
                            <p class="text-muted mb-0">{{ $loggedInUser->email }}</p>
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h6 class="mb-1">Member Since</h6>
                                <p class="text-muted mb-0">{{ $loggedInUser->created_at->format('M Y') }}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <h6 class="mb-1">Last Login</h6>
                            <p class="text-muted mb-0">{{ $loggedInUser->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Placeholder 1 -->
        <div class="col-xl-4 col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> User Growth</h5>
                </div>
                <div class="card-body">
                    <div class="chart-placeholder d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px;">
                        <div class="text-center text-white">
                            <i class="fas fa-chart-line fa-3x mb-3"></i>
                            <h6>Chart Placeholder</h6>
                            <p class="mb-0">User growth over time</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Placeholder 2 -->
        <div class="col-xl-4 col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-pie"></i> System Status</h5>
                </div>
                <div class="card-body">
                    <div class="chart-placeholder d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 8px;">
                        <div class="text-center text-white">
                            <i class="fas fa-chart-pie fa-3x mb-3"></i>
                            <h6>Chart Placeholder</h6>
                            <p class="mb-0">System performance metrics</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Cards Row -->
    <div class="row">
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bell"></i> Recent Activity</h5>
                </div>
                <div class="card-body">
                    <div class="activity-item d-flex align-items-center mb-3">
                        <div class="activity-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">New user registered</h6>
                            <p class="text-muted mb-0">2 minutes ago</p>
                        </div>
                    </div>
                    <div class="activity-item d-flex align-items-center mb-3">
                        <div class="activity-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">User login</h6>
                            <p class="text-muted mb-0">5 minutes ago</p>
                        </div>
                    </div>
                    <div class="activity-item d-flex align-items-center">
                        <div class="activity-icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-cog"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">System update</h6>
                            <p class="text-muted mb-0">1 hour ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-tasks"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <button class="btn btn-primary w-100">
                                <i class="fas fa-plus"></i> Add User
                            </button>
                        </div>
                        <div class="col-6 mb-3">
                            <button class="btn btn-outline-primary w-100">
                                <i class="fas fa-download"></i> Export Data
                            </button>
                        </div>
                        <div class="col-6 mb-3">
                            <button class="btn btn-outline-success w-100">
                                <i class="fas fa-cog"></i> Settings
                            </button>
                        </div>
                        <div class="col-6 mb-3">
                            <button class="btn btn-outline-info w-100">
                                <i class="fas fa-chart-bar"></i> Reports
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




