<!-- resources/views/database/result.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>UTILISATEURS</title>
</head>
<style>


body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

h1 {
    margin-bottom: 20px;
}

#search {
    padding: 8px;
    width: 30%;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
    margin-left: 35% ;
}

#data-table {
    width: 80%;
    margin: 0 auto;
    border-collapse: collapse;
}

#data-table th, #data-table td {
    padding: 10px;
    border: 1px solid #ccc;
}

#data-table th {
    background-color: #f2f2f2;
}

#data-table tbody tr:hover {
    background-color: #f5f5f5;
}

button {
    padding: 8px 12px;
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
}

button:hover {
    background-color: #c82333;
}

</style>
<body>
    <h1 align="center">Connectés à {{$dbName}} :</h1>
    <input type="text" id="search" placeholder="Rechercher...">
    <table id="data-table">
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Application</th>
                <!-- <th>cbSession</th> -->
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->cbUserName }}</td>
                    <td>{{ $item->CB_Type }}</td>
                    <!-- <td>{{ $item->cbSession }}</td> -->
                    <td>
                        <form action="{{ route('delete', ['database' => $dbName, 'cbSession' => $item->cbSession]) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
<br><br>
    <form action="{{ route('deleteAll') }}" method="POST" style="float: left;">
    @csrf
    <input type="hidden" name="database" value="{{ $dbName }}">
    <button type="submit">Vider les tables</button>
    </form>


    
    <form action="{{ route('index') }}" method="GET" style="float: right;">
    @csrf
    <input type="hidden" name="database" value="{{ $dbName }}">
    <button type="submit">Liste bases</button>
    </form>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("search").addEventListener("input", function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll("#data-table tbody tr");

            rows.forEach(function(row) {
                let columns = row.getElementsByTagName("td");
                let found = false;

                for (let i = 0; i < columns.length; i++) {
                    let columnText = columns[i].textContent.toLowerCase();
                    if (columnText.indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }

                if (found) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    });
    </script>


</body>
</html>
