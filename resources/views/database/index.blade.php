<!-- resources/views/database/index.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Liste des bases de données</title>
</head>
<style>
    /* Ajoutez ce CSS dans votre fichier CSS ou dans une balise style dans votre fichier HTML */

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

h1 {
    margin-bottom: 20px;
}

form {
    width: 50%;
    margin: 0 auto;
}

select {
    padding: 8px;
    width: 100%;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
}

button {
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    margin-left: 40%;
    margin-top: 25px;
}

button:hover {
    background-color: #0056b3;
}


</style>
<body>
    <h1 align="center">CHOISIR UNE BASE </h1>
    <form action="{{ route('connect') }}" method="POST">
        @method('POST')
        @csrf
        <select name="database">
            <option value="" selected disabled>Sélectionner une base de données</option>
            @foreach ($databases as $database)

                <option value="{{ $database->name }}">{{ $database->name }}</option>
            @endforeach
        </select>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
