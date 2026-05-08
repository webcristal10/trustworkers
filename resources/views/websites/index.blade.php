<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trustworkers Websites</title>
    <style>
        body { margin:0; font-family:Segoe UI, sans-serif; background:#0f172a; color:#fff; padding:30px; }
        .wrap { max-width:1100px; margin:auto; }
        .box { background:#020617; border:1px solid rgba(34,197,94,.2); border-radius:14px; padding:20px; margin-bottom:20px; }
        input { width:100%; padding:12px; margin:8px 0; border-radius:8px; border:1px solid #334155; background:#0f172a; color:#fff; }
        button, .btn { background:#22c55e; color:#020617; border:0; padding:10px 14px; border-radius:8px; font-weight:700; cursor:pointer; text-decoration:none; display:inline-block; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:12px; border-bottom:1px solid #1e293b; text-align:left; vertical-align:top; }
        code, textarea { background:#0f172a; color:#86efac; border:1px solid #334155; border-radius:8px; padding:10px; width:100%; }
        textarea { min-height:80px; }
        .muted { color:#94a3b8; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Trustworkers Websites</h1>

    @if(session('success'))
        <div class="box">{{ session('success') }}</div>
    @endif

    <div class="box">
        <h2>Add Website</h2>
        <form method="POST" action="/websites">
            @csrf
            <input name="name" placeholder="Website name" required>
            <input name="domain" placeholder="example.com" required>
            <button type="submit">Create Website</button>
        </form>
    </div>

    <div class="box">
        <h2>All Websites</h2>
        <table>
            <thead>
                <tr>
                    <th>Website</th>
                    <th>Status</th>
                    <th>Dashboard</th>
                    <th>Installer Snippet</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($websites as $website)
                <tr>
                    <td>
                        <strong>{{ $website->name }}</strong><br>
                        <span class="muted">{{ $website->domain }}</span><br>
                        <code>{{ $website->tracking_key }}</code>
                    </td>
                    <td>{{ $website->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a class="btn" href="/dashboard?website_id={{ $website->id }}">Open</a>
                    </td>
                    <td>
<textarea readonly onclick="this.select()"><script src="{{ url('/tw.js') }}" data-tracking-key="{{ $website->tracking_key }}" async></script></textarea>
                    </td>
                    <td>
                        <form method="POST" action="/websites/{{ $website->id }}/toggle">
                            @csrf
                            <button type="submit">{{ $website->is_active ? 'Deactivate' : 'Activate' }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
