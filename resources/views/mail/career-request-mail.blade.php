<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuova richiesta di lavoro - The Aulab Post</title>
</head>

<body>

<h1>È arrivata una richiesta per il ruolo di {{ $info['role'] }}</h1>
<p>Ricevuta da {{ $info['email'] }}</p>

<h4>Messaggio:</h4>
<p>{{ $info['message'] }}</p>
</body>
</html>
