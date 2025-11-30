@extends('layouts.material')

@section('title', 'Roles Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Roles Management</h4>
                        <div>
                            @can('create roles')
                                <a href="{{ route('roles.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus me-2"></i>Add New Role
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Search and Filter -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <form method="GET" action="{{ route('roles.index') }}" class="d-flex">
                                <input type="text" name="search" class="form-control me-2" 
                                       placeholder="Search roles..." value="{{ request('search') }}">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary ms-2">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Roles Table -->
                    @if($roles->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Role Name</th>
                                        <th>Permissions</th>
                                        <th>Users Count</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                        <tr>
                                            <td>{{ $role->id }}</td>
                                            <td>
                                                <span class="badge bg-primary">{{ ucfirst($role->name) }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $role->permissions->count() }} permissions</span>
                                                @if($role->permissions->count() > 0)
                                                    <div class="mt-1">
                                                        @foreach($role->permissions->take(3) as $permission)
                                                            <small class="badge bg-secondary me-1">{{ ucwords(str_replace('_', ' ', $permission->name)) }}</small>
                                                        @endforeach
                                                        @if($role->permissions->count() > 3)
                                                            <small class="text-muted">+{{ $role->permissions->count() - 3 }} more</small>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-warning">{{ $role->users()->count() }} users</span>
                                            </td>
                                            <td>{{ $role->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    @can('view roles')
                                                        <a href="{{ route('roles.show', $role) }}" class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endcan
                                                    @can('edit roles')
                                                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endcan
                                                    @can('delete roles')
                                                        <form method="POST" action="{{ route('roles.destroy', $role) }}" 
                                                              style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this role?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $roles->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-shield-alt text-muted mb-3" style="font-size: 3rem;"></i>
                                <h5 class="text-muted">No roles found</h5>
                                <p class="text-muted">Start by creating your first role</p>
                                @can('create roles')
                                    <a href="{{ route('roles.create') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-plus me-2"></i>Add Role
                                    </a>
                                @endcan
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




