@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Create New User</h5>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <form action="{{ route('users.store') }}" method="POST">
                            @csrf
                            
                            <div class="row">
                                <!-- Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control {{ isset($errors) && $errors->has('name') ? 'is-invalid' : '' }}" 
                                           name="name" value="{{ old('name') }}" required>
                                    @if(isset($errors) && $errors->has('name'))
                                        <div class="text-danger text-xs mt-1">{{ $errors->first('name') }}</div>
                                    @endif
                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control {{ isset($errors) && $errors->has('email') ? 'is-invalid' : '' }}" 
                                           name="email" value="{{ old('email') }}" required>
                                    @if(isset($errors) && $errors->has('email'))
                                        <div class="text-danger text-xs mt-1">{{ $errors->first('email') }}</div>
                                    @endif
                                </div>
                            </div>

                            <div class="row">
                                <!-- Password -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control {{ isset($errors) && $errors->has('password') ? 'is-invalid' : '' }}" 
                                           name="password" required>
                                    @if(isset($errors) && $errors->has('password'))
                                        <div class="text-danger text-xs mt-1">{{ $errors->first('password') }}</div>
                                    @endif
                                </div>

                                <!-- Confirm Password -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control {{ isset($errors) && $errors->has('password_confirmation') ? 'is-invalid' : '' }}" 
                                           name="password_confirmation" required>
                                    @if(isset($errors) && $errors->has('password_confirmation'))
                                        <div class="text-danger text-xs mt-1">{{ $errors->first('password_confirmation') }}</div>
                                    @endif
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
                                                       {{ in_array($role->id, old('roles', [])) ? 'checked' : '' }}>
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
                                                       {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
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

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-2"></i>Create User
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
    // Password strength indicator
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
        }
    }
    
    passwordInput.addEventListener('input', checkPasswordMatch);
    confirmInput.addEventListener('input', checkPasswordMatch);
});
</script>
@endsection
