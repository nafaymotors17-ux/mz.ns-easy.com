@extends('layouts/admin')
@section('title','Profile')
@section('m6','active')
@section('content')
<div class="container">
    <h5><i class="fa fa-user" aria-hidden="true"></i> Profile</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Profile</li>
        </ol>
    </nav>
</div>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>User Information</h4>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label for="userId" class="form-label">User ID:</label>
                            <input type="text" class="form-control" id="userId" value="{{$user->id}}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Name:</label>
                            <input type="text" class="form-control" id="name" value="{{$user->name}}" readonly>
                        </div>
                        <div class="mb-3" style="padding-bottom:2.3rem;">
                            <label for="username" class="form-label">Username:</label>
                            <input type="text" class="form-control" id="username" value="{{$user->username}}" readonly>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Password Change</h4>
                </div>
                <div class="card-body">
                    <form method="post" action="profile/password">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $user->id }}">

                        <div class="mb-3">
                            <label for="oldPassword" class="form-label">Old Password:</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="oldPassword" name="oldPassword" placeholder="Enter old password" value="{{$user->password}}" required>
                                <button class="btn btn-outline-primary" type="button" id="toggleOldPassword">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="newPassword" class="form-label">New Password:</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="newPassword" name="newPassword" placeholder="Enter new password" required>
                                <button class="btn btn-outline-primary" type="button" id="toggleNewPassword">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirm Password:</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirmPassword" name="newPassword_confirmation" placeholder="Confirm new password" required>
                                <button class="btn btn-outline-primary" type="button" id="toggleConfirmPassword">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" id="submitButton">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("Profile Loaded!");
    });
</script>
@endsection
@section('exJS')
<script>
    // Password visibility toggle
    const togglePassword = (inputId, toggleId) => {
        const passwordInput = document.getElementById(inputId);
        const toggleButton = document.getElementById(toggleId);

        toggleButton.addEventListener('click', () => {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            toggleButton.innerHTML = type === 'password' ? '<i class="fa fa-eye"></i>' : '<i class="fa fa-eye-slash"></i>';
        });
    };

    togglePassword('oldPassword', 'toggleOldPassword');
    togglePassword('newPassword', 'toggleNewPassword');
    togglePassword('confirmPassword', 'toggleConfirmPassword');
</script>
<script>
    // Check if newPassword and confirmPassword match
    const newPasswordInput = document.getElementById('newPassword');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const submitButton = document.getElementById('submitButton');

    const checkPasswordMatch = () => {
        const newPassword = newPasswordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (newPassword === confirmPassword) {
            submitButton.removeAttribute('disabled');
        } else {
            submitButton.setAttribute('disabled', 'true');
        }
    };

    newPasswordInput.addEventListener('input', checkPasswordMatch);
    confirmPasswordInput.addEventListener('input', checkPasswordMatch);
</script>
@endsection