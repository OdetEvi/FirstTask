<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Books') - {{ config('app.name', 'Laravel') }}</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f5f5f5; }
        h1 { color: #333; text-align: center; }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background-color: #879099;
            color: white;
            border: 1px solid #434647;
        }
        .btn-primary:hover {
            background-color: #5c6975;
        }
        .btn-secondary {
            background-color: #f0f0f0;
            color: #333;
            border: 1px solid #ccc;
        }
        .btn-secondary:hover {
            background-color: #e0e0e0;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 12px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
            border: 1px solid #c3e6cb;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
            border: 1px solid #f5c6cb;
        }
        .error-list {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #f5c6cb;
        }
        .error-list ul {
            margin: 0;
            padding-left: 20px;
        }
        .card {
            background-color: white;
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        input[type="text"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        .error {
            color: #d32f2f;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
        input.error-field,
        textarea.error-field {
            border-color: #d32f2f;
            background-color: #fff5f5;
        }
        .form-actions {
            text-align: center;
            margin-top: 20px;
        }
        @yield('styles')
    </style>
</head>
<body>
    <div class="container">
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="error-message">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="error-list">
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>

