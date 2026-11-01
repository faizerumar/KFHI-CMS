<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thank you | KFHI CMS</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#eef7f1;color:#1f3d2b;font-family:Arial,sans-serif}
        .card{max-width:480px;margin:60px auto;background:#fff;border:1px solid #dce8df;border-radius:16px;padding:32px;text-align:center}
        h1{color:#2e7d32;margin-top:0}
        .btn{display:block;margin-top:18px;padding:13px;border-radius:10px;background:#287843;color:#fff;text-decoration:none;font-weight:700}
    </style>
</head>
<body>
    <div class="card">
        <h1>Thank you!</h1>
        <p>Your response for <strong>{{ $invite->event->title }}</strong> was submitted successfully.</p>
        <a class="btn" href="{{ route('enumerator.invite.show', $token) }}">Submit another response</a>
    </div>
</body>
</html>