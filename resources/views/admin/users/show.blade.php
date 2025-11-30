@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">User Details: {{ $user->name }}</h5>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <div class="row">
                            <!-- User Avatar and Basic Info -->
                            <div class="col-md-4 mb-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                             style="width: 100px; height: 100px;">
                                            <i class="fas fa-user text-white" style="font-size: 3rem;"></i>
                                        </div>
                                        <h4 class="card-title">{{ $user->name }}</h4>
                                        <p class="text-muted">{{ $user->email }}</p>
                                        <div class="mt-3">
                                            @if($user->roles->count() > 0)
                                                @foreach($user->roles as $role)
                                                    <span class="badge bg-info me-1">{{ ucfirst($role->name) }}</span>
                                                @endforeach
                                            @else
                                                <span class="badge bg-secondary">No Role Assigned</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- User Information -->
                            <div class="col-md-8 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">User Information</h5>
                                        
                                        <div class="row mt-4">
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">User ID</h6>
                                                <p class="text-dark">#{{ $user->id }}</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Email</h6>
                                                <p class="text-dark">{{ $user->email }}</p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Created</h6>
                                                <p class="text-dark">{{ $user->created_at->format('M d, Y H:i') }}</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Last Updated</h6>
                                                <p class="text-dark">{{ $user->updated_at->format('M d, Y H:i') }}</p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Email Verified</h6>
                                                <p class="text-dark">
                                                    @if($user->email_verified_at)
                                                        <span class="badge bg-success">Verified</span>
                                                        <small class="text-muted d-block">{{ $user->email_verified_at->format('M d, Y') }}</small>
                                                    @else
                                                        <span class="badge bg-warning">Not Verified</span>
                                                    @endif
                                                </p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Status</h6>
                                                <p class="text-dark">
                                                    <span class="badge bg-success">Active</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Roles and Permissions -->
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Assigned Roles</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($user->roles->count() > 0)
                                            @foreach($user->roles as $role)
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="badge bg-info">{{ ucfirst($role->name) }}</span>
                                                    <small class="text-muted">{{ $role->permissions->count() }} permissions</small>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="text-muted">No roles assigned</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Direct Permissions</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($user->getDirectPermissions()->count() > 0)
                                            @foreach($user->getDirectPermissions() as $permission)
                                                <span class="badge bg-secondary me-1 mb-1">{{ ucwords(str_replace('_', ' ', $permission->name)) }}</span>
                                            @endforeach
                                        @else
                                            <p class="text-muted">No direct permissions assigned</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">All Permissions ({{ $user->getAllPermissions()->count() }})</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($user->getAllPermissions()->count() > 0)
                                            @foreach($user->getAllPermissions() as $permission)
                                                <span class="badge bg-success me-1 mb-1">{{ ucwords(str_replace('_', ' ', $permission->name)) }}</span>
                                            @endforeach
                                        @else
                                            <p class="text-muted">No permissions assigned</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 mb-4">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Users
                            </a>
                            @can('edit users')
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-2"></i>Edit User
                                </a>
                            @endcan
                            @can('delete users')
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                            <i class="fas fa-trash me-2"></i>Delete User
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Cannot delete your own account</span>
                                @endif
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
