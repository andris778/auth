<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sākumlapa</title>
</head>
<body>

    {{-- Šo redzēs tikai ielogojušies lietotāji --}}
    @auth
        <p>Sveiks, {{ Auth::user()->first_name }}</p>
    @endauth

    {{-- Šo redzēs tikai tie, kas nav ielogojušies --}}
    @guest
        <p>Sveiks, viesi!</p>
    @endguest

</body>
</html>