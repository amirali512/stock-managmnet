@extends('layouts.material')

@section('title', 'Role Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Role Details: {{ ucfirst($role->name) }}</h4>
                        <div>
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Roles
                            </a>
                            @can('edit roles')
                                <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-2"></i>Edit Role
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Role Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Role Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <h6 class="text-primary">Role ID</h6>
                                            <p class="text-dark">#{{ $role->id }}</p>
                                        </div>
                                        <div class="col-sm-6">
                                            <h6 class="text-primary">Role Name</h6>
                                            <p class="text-dark">
                                                <span class="badge bg-primary">{{ ucfirst($role->name) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <h6 class="text-primary">Created</h6>
                                            <p class="text-dark">{{ $role->created_at->format('M d, Y H:i') }}</p>
                                        </div>
                                        <div class="col-sm-6">
                                            <h6 class="text-primary">Last Updated</h6>
                                            <p class="text-dark">{{ $role->updated_at->format('M d, Y H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Statistics</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <h6 class="text-primary">Total Permissions</h6>
                                            <p class="text-dark">
                                                <span class="badge bg-success">{{ $role->permissions->count() }}</span>
                                            </p>
                                        </div>
                                        <div class="col-sm-6">
                                            <h6 class="text-primary">Users with this Role</h6>
                                            <p class="text-dark">
                                                <span class="badge bg-warning">{{ $role->users()->count() }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Permissions -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Assigned Permissions ({{ $role->permissions->count() }})</h6>
                                </div>
                                <div class="card-body">
                                    @if($role->permissions->count() > 0)
                                        @php
                                            $permissionGroups = [
                                                'Products' => $role->permissions->filter(function($p) { return str_contains($p->name, 'product'); }),
                                                'Users' => $role->permissions->filter(function($p) { return str_contains($p->name, 'user'); }),
                                                'Roles' => $role->permissions->filter(function($p) { return str_contains($p->name, 'role'); }),
                                            ];
                                        @endphp

                                        @foreach($permissionGroups as $groupName => $groupPermissions)
                                            @if($groupPermissions->count() > 0)
                                                <div class="mb-3">
                                                    <h6 class="text-primary">{{ $groupName }} Permissions ({{ $groupPermissions->count() }})</h6>
                                                    <div class="permission-group">
                                                        @foreach($groupPermissions as $permission)
                                                            <span class="badge bg-success me-1 mb-1">{{ ucwords(str_replace('_', ' ', $permission->name)) }}</span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    @else
                                        <p class="text-muted">No permissions assigned to this role</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Users with this Role -->
                    @if($role->users()->count() > 0)
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Users with this Role ({{ $role->users()->count() }})</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Created</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($role->users as $user)
                                                        <tr>
                                                            <td>{{ $user->id }}</td>
                                                            <td>{{ $user->name }}</td>
                                                            <td>{{ $user->email }}</td>
                                                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Roles
                        </a>
                        @can('edit roles')
                            <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit Role
                            </a>
                        @endcan
                        @can('delete roles')
                            <form method="POST" action="{{ route('roles.destroy', $role) }}" 
                                  style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this role?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash me-2"></i>Delete Role
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




