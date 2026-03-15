<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gallery')</title>
   <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    
    /* Background sedikit lebih soft agar mata tidak lelah */
    body { background-color: #f8fbfe; color: #0277bd; line-height: 1.6; } 
    
    /* Navbar dengan gradasi biru profesional */
    nav { 
        background: linear-gradient(135deg, #0288d1 0%, #29b6f6 100%); 
        padding: 15px 40px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        box-shadow: 0 4px 12px rgba(2, 136, 209, 0.2); 
    }
    
    .nav-brand { color: #FFFFFF; font-size: 24px; font-weight: 700; text-decoration: none; letter-spacing: 0.5px; }
    
    .nav-links { display: flex; gap: 30px; align-items: center; }
    
    .nav-links a { 
        color: #e1f5fe; 
        text-decoration: none; 
        font-size: 15px; 
        font-weight: 500; 
        transition: 0.3s; 
    }
    .nav-links a:hover { color: #ffffff; }
    
    /* Tombol logout dengan kontras yang pas */
    .btn-logout { 
        background-color: #01579b; 
        color: white; 
        border: none; 
        padding: 8px 20px; 
        border-radius: 8px; 
        cursor: pointer; 
        font-size: 14px; 
        font-weight: 600; 
        transition: 0.3s; 
    }
    .btn-logout:hover { background-color: #004080; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
    
    .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
    
    /* Card dengan border-radius yang lebih elegan */
    .card { 
        background-color: #FFFFFF; 
        border-radius: 12px; 
        padding: 30px; 
        box-shadow: 0 6px 20px rgba(2, 119, 189, 0.08); 
        border: 1px solid #e1f5fe;
    }
    
    /* Judul card dengan aksen garis bawah biru lembut */
    .card-title { 
        color: #01579b; 
        margin-bottom: 20px; 
        border-bottom: 2px solid #b3e5fc; 
        padding-bottom: 12px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        font-size: 20px;
    }
</style>
</head>
<body>
  <nav>
    <a href="{{ route('home') }}" class="nav-brand">Gallery</a>
    <div class="nav-links">
        <a href="{{ route('home') }}">Beranda</a>
        
        @auth
            <a href="{{ route('album.index') }}">Kelola Album</a>
            <a href="{{ route('foto.index') }}">Kelola Foto</a>
        @endauth
        
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout ({{ auth()->user()->Username }})</button>
        </form>
    </div>
</nav>

    <div class="container">
        @if(session('error'))
            <div style="background-color: #FFCDD2; color: #B71C1C; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; text-align: center; border: 1px solid #EF9A9A;">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>