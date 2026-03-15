<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gallery</title>
 <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
    
    body { 
        background-color: #f0f7fb; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        height: 100vh; 
        color: #01579b; 
    }

    .card { 
        background-color: #FFFFFF; 
        padding: 40px; 
        border-radius: 12px; 
        box-shadow: 0 4px 15px rgba(2, 136, 209, 0.1); 
        width: 100%; 
        max-width: 400px; 
        border-top: 4px solid #29b6f6; /* Warna biru */
    }

    .card h2 { text-align: center; margin-bottom: 20px; color: #01579b; }

    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; color: #0277bd; }

    .form-group input { 
        width: 100%; padding: 10px; border: 1px solid #b3e5fc; 
        border-radius: 6px; outline: none; font-size: 14px; transition: 0.3s; 
    }

    .form-group input:focus { 
        border-color: #29b6f6; 
        box-shadow: 0 0 5px rgba(41, 182, 246, 0.3); 
    }

    .btn { 
        width: 100%; padding: 12px; background-color: #0288d1; color: white; 
        border: none; border-radius: 6px; font-size: 16px; font-weight: bold; 
        cursor: pointer; transition: background-color 0.3s; 
    }

    .btn:hover { background-color: #01579b; box-shadow: 0 4px 8px rgba(1, 87, 155, 0.2); }

    .alert { padding: 10px; margin-bottom: 15px; border-radius: 6px; font-size: 14px; text-align: center; font-weight: 500; }
    .alert-success { background-color: #e1f5fe; color: #0277bd; border: 1px solid #b3e5fc; }
    .alert-danger { background-color: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }

    .link { text-align: center; margin-top: 15px; font-size: 14px; }
    .link a { color: #0288d1; text-decoration: none; font-weight: bold; }
    .link a:hover { text-decoration: underline; color: #01579b; }
</style>
</head>
<body>
    <div class="card">
        <h2>Gallery</h2>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="Username">Username</label>
                <input type="text" id="Username" name="Username" required autofocus>
            </div>
            <div class="form-group">
                <label for="Password">Password</label>
                <input type="password" id="Password" name="Password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <div class="link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>
</body>
</html>