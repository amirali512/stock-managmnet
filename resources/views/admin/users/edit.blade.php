@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit User: {{ $user->name }}</h5>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <form action="{{ route('users.update', $user) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="row">
                                <!-- Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <!-- Password -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           name="password">
                                    <div class="form-text">Leave blank to keep current password</div>
                                    @error('password')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                           name="password_confirmation">
                                    @error('password_confirmation')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Roles -->
                            <div class="mb-3">
                                <label class="form-label">Roles <span class="text-danger">*</span></label>
                                <div class="row">
                                    @foreach($roles as $role)
                                        <div class="col-md-4 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="roles[]" 
                                                       value="{{ $role->id }}" id="role_{{ $role->id }}"
                                                       {{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="role_{{ $role->id }}">
                                                    {{ ucfirst($role->name) }}
                                                    <small class="text-muted d-block">({{ $role->permissions->count() }} permissions)</small>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if(isset($errors) && $errors->has('roles'))
                                    <div class="text-danger text-xs mt-1">{{ $errors->first('roles') }}</div>
                                @endif
                            </div>

                            <!-- Current Permissions Summary -->
                            <div class="mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Current Permissions Summary</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6 class="text-primary">Via Roles ({{ $user->getPermissionsViaRoles()->count() }})</h6>
                                                @if($user->getPermissionsViaRoles()->count() > 0)
                                                    @foreach($user->getPermissionsViaRoles() as $permission)
                                                        <span class="badge bg-info me-1 mb-1">{{ ucwords(str_replace('_', ' ', $permission->name)) }}</span>
                                                    @endforeach
                                                @else
                                                    <p class="text-muted">No permissions via roles</p>
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="text-primary">Direct Permissions ({{ $user->getDirectPermissions()->count() }})</h6>
                                                @if($user->getDirectPermissions()->count() > 0)
                                                    @foreach($user->getDirectPermissions() as $permission)
                                                        <span class="badge bg-secondary me-1 mb-1">{{ ucwords(str_replace('_', ' ', $permission->name)) }}</span>
                                                    @endforeach
                                                @else
                                                    <p class="text-muted">No direct permissions</p>
                                                @endif
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="text-center">
                                            <strong>Total Permissions: {{ $user->getAllPermissions()->count() }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Direct Permissions -->
                            <div class="mb-3">
                                <label class="form-label">Additional Direct Permissions</label>
                                <small class="text-muted d-block mb-2">These permissions will be added to the user in addition to their role permissions</small>
                                <div class="row">
                                    @foreach($permissions as $permission)
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                       value="{{ $permission->id }}" id="permission_{{ $permission->id }}"
                                                       {{ in_array($permission->id, old('permissions', $user->getDirectPermissions()->pluck('id')->toArray())) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                    {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if(isset($errors) && $errors->has('permissions'))
                                    <div class="text-danger text-xs mt-1">{{ $errors->first('permissions') }}</div>
                                @endif
                            </div>

                            <!-- User Info -->
                            <div class="mb-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="text-dark">User Information</h6>
                                        <div class="row text-sm">
                                            <div class="col-md-6">
                                                <strong>Created:</strong> {{ $user->created_at->format('M d, Y H:i') }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Last Updated:</strong> {{ $user->updated_at->format('M d, Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                                <a href="{{ route('users.show', $user) }}" class="btn btn-info">
                                    <i class="fas fa-eye me-2"></i>View
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-2"></i>Update User
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password match validation
    const passwordInput = document.querySelector('input[name="password"]');
    const confirmInput = document.querySelector('input[name="password_confirmation"]');
    
    function checkPasswordMatch() {
        if (passwordInput.value && confirmInput.value) {
            if (passwordInput.value === confirmInput.value) {
                confirmInput.classList.remove('is-invalid');
                confirmInput.classList.add('is-valid');
            } else {
                confirmInput.classList.remove('is-valid');
                confirmInput.classList.add('is-invalid');
            }
        } else {
            confirmInput.classList.remove('is-valid', 'is-invalid');
        }
    }
    
    passwordInput.addEventListener('input', checkPasswordMatch);
    confirmInput.addEventListener('input', checkPasswordMatch);
});
</script>
@endsection
