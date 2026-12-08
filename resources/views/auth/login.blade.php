<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pieteikšanās</title>
</head>
<body>
    <h1>Pieteikties</h1>

    <form action="/login" method="POST">
        @csrf

        {{-- Kļūdu attēlošana --}}
        @if ($errors->any())
            <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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

        <!-- Poga -->
        <div>
            <button type="submit">Pieteikties</button>
        </div>
    </form>

</body>
</html>