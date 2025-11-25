<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        /* Basic Reset */
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            height: 100%;
            background-image: url('https://img.freepik.com/free-photo/black-friday-elements-assortment_23-2149074076.jpg?w=996&t=st=1723319619~exp=1723320219~hmac=5f0e00e1aad26caa186272ef2d09cfba8a14f4c6ed3744ca8339a39a37aeffa9'); /* Background image */
            background-size: cover; /* Cover background image */
            background-position: center; /* Center the background image */
        }

        /* Centered Container */
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            width: 100vw;
            overflow: hidden; /* Prevent scrolling */
        }

        /* Registration Box */
        .registration-box {
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 10px;
            width: 100%;
            max-width: 400px; /* Set max-width for the box */
            text-align: center;
            background: transparent; /* White background with some opacity */
        }

        /* Heading */
        .registration-box h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
        }

        /* Input Styles */
        .registration-box input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 12px;
        }
        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="password"] {
            border: 1px solid #FFFFFF; /* Light border for contrast */
            padding: 10px;
            border-radius: 4px; /* Rounded corners for input */
            width: 100%; /* Full width of container */
            box-sizing: border-box; /* Includes padding and border in width */
        }

        /* Label Styles */
        .registration-box label {
            text-align: left;
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
        }

        /* Error Message Styles */
        .registration-box .error {
            color: #e74c3c;
            font-size: 14px;
            margin-top: -8px;
            margin-bottom: 16px;
            text-align: left;
        }

        /* Button Styles */
        .registration-box button {
            background-color: lightseagreen; /* Blue background */
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s, transform 0.3s;
        }

        .registration-box button:hover {
            background: #0056b3; /* Darker blue on hover */
            transform: translateY(-2px);
        }

        /* Login Link */
        .registration-box .login-link {
            display: block;
            margin: 12px 0;
            color: black;
            text-decoration: none;
            font-size: 14px;
        }

        .registration-box .login-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="registration-box">
            <h2>Register</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-4">
                    <label for="name">{{ __('Name') }}</label>
                    <input id="name" type="text" name="name" style="background-color:transparent;" value="{{ old('name') }}" required autofocus autocomplete="name">
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="mt-4">
                    <label for="email">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" style="background-color:transparent;" value="{{ old('email') }}" required autocomplete="username">
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="mt-4">
                    <label for="phone">{{ __('Phone') }}</label>
                    <input id="phone" type="number" name="phone" value="{{ old('phone') }}" required autocomplete="phone" style="background-color:transparent;">
                    @error('phone')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Address -->
                <div class="mt-4">
                    <label for="address">{{ __('Address') }}</label>
                    <input id="address" type="text" name="address" style="background-color:transparent;" value="{{ old('address') }}" required autocomplete="address">
                    @error('address')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <label for="password">{{ __('Password') }}</label>
                    <input id="password" style="background-color:transparent;" type="password" name="password" required autocomplete="new-password">
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                    <input id="password_confirmation" type="password" style="background-color:transparent;" name="password_confirmation" required autocomplete="new-password">
                    @error('password_confirmation')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex items-center justify-end mt-4">
                    <a class="login-link" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <button type="submit">
                        {{ __('Register') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
