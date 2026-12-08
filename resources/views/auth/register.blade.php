<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reģistrācija</title>
</head>
<body>
    <h1>Reģistrēties</h1>

    <form action="/register" method="POST">
        @csrf

        {{-- Kļūdu attēlošanas bloks --}}
        @if ($errors->any())
            <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Vārds -->
        <div>
            <label for="first_name">Vārds:</label>
            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
        </div>
        <br>

        <!-- Uzvārds -->
        <div>
            <label for="last_name">Uzvārds:</label>
            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
        </div>
        <br>

        <!-- E-pasts -->
        <div>
            <label for="email">E-pasts:</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <br>

        <!-- Parole -->
        <div>
            <label for="password">Parole:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <br>

        <!-- Paroles apstiprināšana (OBLIGĀTI ar nosaukumu password_confirmation) -->
        <div>
            <label for="password_confirmation">Apstiprināt paroli:</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <br>

        <!-- Poga -->
        <div>
            <button type="submit">Reģistrēties</button>
        </div>
    </form>

</body>
</html>