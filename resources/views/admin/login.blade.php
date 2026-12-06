<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TFUNNIE Admin</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #fffaf4; font-family: Inter, system-ui, sans-serif; color: #2f2622; }
        .card { width: min(460px, calc(100% - 32px)); padding: 32px; border-radius: 24px; background: #fff; border: 1px solid rgba(47,38,34,0.08); box-shadow: 0 20px 60px rgba(47,38,34,0.08); }
        h1 { margin: 0 0 20px; font-size: 1.5rem; }
        label { display: block; margin: 14px 0 6px; font-size: 0.9rem; }
        input { width: 100%; padding: 12px 14px; border: 1px solid rgba(47,38,34,0.16); border-radius: 12px; font: inherit; }
        button { margin-top: 18px; width: 100%; padding: 12px 14px; border: 0; border-radius: 12px; background: #033859; color: #fff; font: inherit; font-weight: 600; cursor: pointer; }
        .error { margin-top: 12px; color: #b42318; font-size: 0.92rem; }
    </style>
</head>
<body>
    <form class="card" method="POST" action="{{ route('admin.login.store') }}">
        @csrf
        <h1>TFUNNIE Admin</h1>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Password</label>
        <input type="password" name="password" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror
        <button type="submit">Log in</button>
    </form>
</body>
</html>
