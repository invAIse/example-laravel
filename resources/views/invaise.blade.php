<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>invAIse SDK example (Laravel)</title>
</head>
<body style="font-family: system-ui, sans-serif; max-width: 640px; margin: 40px auto; padding: 0 16px; line-height: 1.5">
    <h1>invAIse SDK example</h1>
    @if ($checkout === 'success')
        <p role="status">Thank you! Your payment is being processed; a webhook tells this app when it is done.</p>
    @elseif ($checkout === 'cancelled')
        <p role="status">Checkout cancelled.</p>
    @endif

    <h2>1. Buy</h2>
    <form action="/checkout" method="post">
        @csrf
        <label>Users <input name="quantity" type="number" min="1" value="1" style="width: 60px"></label>
        <button type="submit">Buy now</button>
    </form>

    <h2>2. Licence key</h2>
    <form action="/license" method="post">
        @csrf
        <p><input name="license_key" placeholder="XXXX-XXXX-XXXX-XXXX" required style="width: 100%"></p>
        <p><input name="domain" placeholder="Domain or device id (leave empty for a SaaS check)" style="width: 100%"></p>
        <p>
            <button name="action" value="activate">activate</button>
            <button name="action" value="validate">validate</button>
            <button name="action" value="deactivate">deactivate</button>
        </p>
    </form>
    @if ($result)
        <pre style="background: #f1f5f9; padding: 12px; overflow-x: auto">{{ json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
    @endif

    <h2>3. Webhooks</h2>
    <p>Point your product line's webhook at <code>{{ url('/invaise/webhook') }}</code> and use <b>Send test event</b>;
        this app verifies the signature and writes the event to the log.</p>
</body>
</html>
