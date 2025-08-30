<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Proximity Result</title>
</head>
<body>
    <h1>Result</h1>

    @if(isset($data['within_range']) && $data['within_range'] === true)
        <p>✅ Delivery is within {{ $data['distance'] }} meters! It is within the delivery radius (m).</p>
    @else
        <p>❌ Delivery is {{ $data['distance'] ?? 'unknown' }} meters away. It's not within the delivery radius (m).</p>
    @endif

    <a href="{{ url('/proximity-form') }}">← Back</a>
</body>
</html>
