<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - EarnHub</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/styles.css') }}">
    <script>
        window.routes = {
            login: "{{ route('Auth.login') }}",
            signup: "{{ route('Auth.register.post') }}",
            dashboard: "{{ route('dashboard.index') }}",
            index: "{{ route('index') }}"
        };
    </script>
    {{-- JS --}}
    <script defer src="{{ asset('asset/shared.js') }}"></script>
    {{-- <script defer src="{{ asset('asset/signup.js') }}"></script> --}}
</head>
<body>
    <div class="container">
        <header>
            <nav class="navbar">
                <div class="nav-brand">
                    <h2><a href="./index.html" style="color: white; text-decoration: none;">EarnHub</a></h2>
                </div>
                <div class="nav-links" id="nav-links"></div>
            </nav>
        </header>

        <main>
            <div class="form-container">
                <h2 style="text-align: center; margin-bottom: 2rem;">Create Account</h2>
               <div id="message">
    {{-- @if(session('success'))
        <div class="message success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="message error">
            <ul style="margin: 0; padding-left: 15px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}
</div>

                <form id="signup-form" action="{{ route('Auth.register.post') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username"  placeholder="Enter your username">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email"  placeholder="Enter your email">
                    </div>
                     <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required placeholder="Enter your full name">
                    </div>
                     <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" placeholder="Enter your phone number">
                    </div>
                    <div class="form-group">
                        <label for="jazzcash_number">JazzCash Number</label>
                        <input type="text" id="jazzcash_number" name="jazzcash_number" placeholder="Enter your JazzCash number">
                    </div>
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password"  placeholder="Create a password">
                        @error('password')
                            <span class="error" style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input type="password" id="confirm_password" name="password_confirmation" placeholder="Confirm your password">
                        @error('confirm_password')
                            <span class="error" style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Create Account</button>
                </form>
                <p style="text-align: center; margin-top: 1rem;">
                    Already have an account? <a href="{{ route('Auth.login') }}" style="color: #4ECDC4;">Login here</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>


