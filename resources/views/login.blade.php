<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login :: NS2</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .background-container {
            position: fixed;
            width: 100%;
            height: 100%;
            background: url('assets/images/login/login-bg.jpg') center/cover;
            z-index: -1;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #257CFF;
            opacity: 0.6;
            z-index: -1;
        }

        .login-container {
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 40px;
            width: 400px;
            text-align: center;
            z-index: 1;
        }

        .login-container h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .login-form {
            display: flex;
            flex-direction: column;
        }

        .input-container {
            position: relative;
            margin-bottom: 15px;
        }

        .login-form input {
            width: calc(100% - 6px); /* Adjusted width to accommodate the border */
            padding: 15px;
            border-left: 5px solid #257CFF;
            border-right:0px;
            border-top:0px;
            border-bottom:0px;
            border-radius: 0; /* Removed border-radius */
            box-sizing: border-box;
            font-size: 16px;
            transition: all 0.3s;
            padding-left: 10px;
            background-color: #d5d6d63e;
        }

        .login-form input:focus {
            outline: none;
            border-color: #4285f4;
        }

        .login-form input.has-value + label {
            top: 5px;
            left: 10px;
            font-size: 12px;
            color: #4285f4;
        }

        .login-form label {
            position: absolute;
            top: 15px;
            left: 13px; /* Adjusted left position */
            pointer-events: none;
            font-size: 16px;
            color: #666;
            transition: all 0.3s;
        }

        .login-form .eye-icon {
            position: absolute;
            top: 18px;
            right: 15px;
            cursor: pointer;
        }

        .login-form button {
            background-color: #4285f4;
            color: #fff;
            padding: 15px;
            border: none;
            border-radius: 0px;
            cursor: pointer;
            font-size: 16px;
        }

        .login-form button:hover {
            background-color: #357ae8;
        }

        .signup-link {
            margin-top: 20px;
        }

        .signup-link a {
            color: #4285f4;
            text-decoration: none;
            font-size: 14px;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .logtext{
            font-size: 26px;
            font-weight: 900;
        }

        .color-primary{
            color: #4285f4;
        }
    </style>
</head>
<body>
    <div class="background-container"></div>
    <div class="overlay"></div>
    <div class="login-container">
    <span class="logtext"><span class="color-primary">N</span>S MANAGEMENT</span>
        <h2>Login</h2>
        <form class="login-form" action="/login" method="post">
            @csrf
            <div class="input-container">
                <input type="text" name="username" id="username" class="has-value" required>
                <label for="username">Username</label>
            </div>
            <div class="input-container">
                <input type="password" name="password" id="password" class="has-value" required>
                <label for="password">Password</label>
                <span class="eye-icon" onclick="togglePasswordVisibility('password')">
                    <img src="assets/images/login/eye-icon.png" alt="Toggle Password Visibility">
                </span>
            </div>
            <button type="submit">Login</button>
        </form>
        <br>
        <div style="text-align: center;">
            @if($errors->any())
            <div style="color:red;">
                <strong>{{$errors->first()}}</strong>
            </div>
            @endif
        </div>
    </div>

    <script>
        function togglePasswordVisibility(inputId) {
            const passwordInput = document.getElementById(inputId);
            const passwordToggle = document.querySelector('.eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordToggle.innerHTML = '<img src="assets/images/login/eye-slash-icon.png" alt="Toggle Password Visibility">';
            } else {
                passwordInput.type = 'password';
                passwordToggle.innerHTML = '<img src="assets/images/login/eye-icon.png" alt="Toggle Password Visibility">';
            }
        }

        // Move the placeholder when data is entered
        const inputElements = document.querySelectorAll('.login-form input');

        inputElements.forEach(input => {
            input.addEventListener('input', () => {
                const label = input.previousElementSibling;

                if (input.value.trim() !== '') {
                    label.classList.add('has-value');
                } else {
                    label.classList.remove('has-value');
                }
            });
        });
    </script>
</body>
</html>
