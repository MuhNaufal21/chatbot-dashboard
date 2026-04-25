<!DOCTYPE html>
<html>
<head>
    <title>Chat Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Dashboard Chat WhatsApp</h3>

    <div class="card mt-3">
        <div class="card-body">

            @foreach($messages as $msg)
                <div class="border-bottom mb-2 pb-2">
                    <strong>{{ $msg->phone }}</strong><br>
                    <small>{{ $msg->created_at }}</small><br>
                    <p>{{ $msg->message }}</p>
                </div>
            @endforeach

        </div>
    </div>
</div>

</body>
</html>