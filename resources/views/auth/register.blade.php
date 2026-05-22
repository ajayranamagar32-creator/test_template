<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ElectroShop</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Base */
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #38b2ac, #3b82f6, #6366f1);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Glassmorphic container */
        .glass-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 2rem;
            border-radius: 2rem;
            width: 380px;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            transition: all 0.3s ease-in-out;
        }
        .glass-container:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }

        /* Input Fields */
        .form-group {
            position: relative;
            margin-bottom: 1rem;
        }

        input, select {
            width: 100%;
            padding: 0.9rem 1rem;
            border-radius: 1rem;
            border: 1px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.15);
            color: white;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }
        input:focus, select:focus {
            border-color: white;
            box-shadow: 0 0 5px rgba(255,255,255,0.5);
            background: rgba(255,255,255,0.2);
        }

        /* Floating Labels */
        label {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: white;
            pointer-events: none;
            transition: all 0.3s ease;
        }
        input:focus + label,
        input:not(:placeholder-shown) + label {
            top: -0.6rem;
            left: 1rem;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.85);
            background: rgba(0,0,0,0.1);
            padding: 0 0.25rem;
            border-radius: 0.25rem;
        }

        /* Password toggle */
        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            user-select: none;
        }

        /* Buttons */
        .btn {
            width: 100%;
            padding: 0.9rem;
            border-radius: 1rem;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }
        .btn-register {
            background: white;
            color: #6366f1;
        }
        .btn-register:hover {
            background: #e5e7eb;
            transform: scale(1.03);
        }

        .social-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }
        .social-buttons button {
            padding: 0.6rem 1.2rem;
            border-radius: 1rem;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .facebook-btn {
            background: #1877f2;
            color: white;
        }
        .facebook-btn:hover {
            background: #145dbf;
        }
        .google-btn {
            background: #db4437;
            color: white;
        }
        .google-btn:hover {
            background: #b33c2e;
        }

        .login-link {
            text-align: center;
            margin-top: 0.5rem;
            font-size: 0.875rem;
        }
        .login-link a {
            color: white;
            text-decoration: underline;
            transition: color 0.3s ease;
        }
        .login-link a:hover {
            color: #e5e7eb;
        }

        /* Error message */
        .error-msg {
            background: #f56565;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            text-align: center;
            margin-bottom: 1rem;
        }

    </style>
</head>
<body>

<div class="glass-container">

    <h2>Create Account</h2>

    @if(session('error'))
        <p class="error-msg">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <input type="text" name="name" placeholder="Full Name" >
            <label>Full Name</label>
        </div>

        <div class="form-group">
            <input type="email" name="email" placeholder="Email" >
            <label>Email</label>
        </div>

        <div class="form-group">
            <select name="role_id" required>
                <option value="">Select Role</option>
                <option value="1">Admin</option>
                <option value="2">User</option>
            </select>
        </div>

        <div class="form-group">
            <input type="password" name="password" id="password" placeholder="Password" >
            <label>Password</label>
            <span class="toggle-password" onclick="togglePassword('password')">👁</span>
        </div>

        <div class="form-group">
            <input type="password" name="password_confirmation" id="confirmPassword" placeholder="Confirm Password" >
            <label>Confirm Password</label>
            <span class="toggle-password" onclick="togglePassword('confirmPassword')">👁</span>
        </div>

        <button type="submit" class="btn btn-register">Register</button>

        <div class="login-link">
            <a href="{{ route('login') }}">Already have an account? Login</a>
        </div>

        <div class="social-buttons">
            <button class="facebook-btn">Facebook</button>
            <button class="google-btn">Google</button>
        </div>

    </form>

</div>

<script>
function togglePassword(id) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>