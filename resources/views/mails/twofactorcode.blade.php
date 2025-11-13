<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Code de confirmation</title>
</head>

<body>

    <h3 style="margin-bottom: 5px;">Bonjour {{ $name }},</h3>

    <div>Utilisez le code ci-dessous pour confirmer votre e-mail.</div>
    <h1>{{ $code }}</h1>

    <p>Merci !!!</p>

</body>

</html>
