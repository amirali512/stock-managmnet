@extends('layouts.material')

@section('title', 'Edit Role')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Edit Role: {{ ucfirst($role->name) }}</h4>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Roles
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('roles.update', $role) }}">
                        @csrf
                        @method('PUT')

                        <!-- Role Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control {{ isset($errors) && $errors->has('name') ? 'is-invalid' : '' }}" 
                                   id="name" name="name" value="{{ old('name', $role->name) }}" required>
                            @if(isset($errors) && $errors->has('name'))
                                <div class="text-danger text-xs mt-1">{{ $errors->first('name') }}</div>
                            @endif
                        </div>

                        <!-- Current Permissions Summary -->
                        <div class="mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Current Permissions ({{ $role->permissions->count() }})</h6>
                                </div>
                                <div class="card-body">
                                    @if($role->permissions->count() > 0)
                                        @foreach($role->permissions as $permission)
                                            <span class="badge bg-success me-1 mb-1">{{ ucwords(str_replace('_', ' ', $permission->name)) }}</span>
                                        @endforeach
                                    @else
                                        <p class="text-muted">No permissions assigned</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Permissions -->
                        <div class="mb-3">
                            <label class="form-label">Assign Permissions</label>
                            <small class="text-muted d-block mb-3">Select the permissions for this role</small>
                            
                            <div class="row">
                                @php
                                    $permissionGroups = [
                                        'Products' => $permissions->filter(function($p) { return str_contains($p->name, 'product'); }),
                                        'Users' => $permissions->filter(function($p) { return str_contains($p->name, 'user'); }),
                                        'Roles' => $permissions->filter(function($p) { return str_contains($p->name, 'role'); }),
                                    ];
                                @endphp

                                @foreach($permissionGroups as $groupName => $groupPermissions)
                                    @if($groupPermissions->count() > 0)
                                        <div class="col-md-4 mb-4">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h6 class="mb-0">{{ $groupName }} Permissions</h6>
                                                </div>
                                                <div class="card-body">
                                                    @foreach($groupPermissions as $permission)
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                   value="{{ $permission->id }}" id="permission_{{ $permission->id }}"
                                                                   {{ in_array($permission->id, old('permissions', $role->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                                {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            @if(isset($errors) && $errors->has('permissions'))
                                <div class="text-danger text-xs mt-1">{{ $errors->first('permissions') }}</div>
                            @endif
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i>Update Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




