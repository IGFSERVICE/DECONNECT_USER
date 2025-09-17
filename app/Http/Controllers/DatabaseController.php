<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DatabaseModel;

class DatabaseController extends Controller
{
    public function index()
    {
        // Récupérer la liste des bases de 
		
        $databases = DB::select("SELECT name FROM dbo.sysdatabases WHERE name NOT IN ('master', 'tempdb', 'model', 'msdb', 'BIJOU', 'C_MODEL')");

        return view('database.index', compact('databases'));
    }

    public function connect(Request $request)
    {
        $dbName = $request->input('database');
        // dd($dbName);

        // Effectuer la connexion à la base de données sélectionnée
        config(['database.connections.sqlsrv.database' => $dbName]);
        $data = DB::select("SELECT cbUserName, CB_Type , cbSession
        FROM .$dbName.dbo.cbUserSession"); // Récupérer les données
        // dd($data);

        return view('database.result', compact('data','dbName'));
    }


    public function delete(Request $request, $dbName, $cbSession)
    {
       
        config(['database.connections.sqlsrv.database' => $dbName]);
        // return($dbName);
        
        DB::table(DB::raw("{$dbName}.dbo.cbUserSession"))->where('cbSession', $cbSession)->delete();
        $data = DB::table('cbUserSession')
        ->select('cbUserName', 'CB_Type', 'cbSession')
        ->get();
        // Retourner la vue avec les données mises à jour et la base de données sélectionnée
        return view('database.result', compact('data', 'dbName'));


        
    }

  public function deleteAll(Request $request)
{
    $dbName = $request->input('database');
    config(['database.connections.sqlsrv.database' => $dbName]);
	 // Exécuter la commande DBCC CBSQLXP(free)
    DB::statement('DBCC CBSQLXP(free)');

    // Liste des tables à vider
    $tablesToClear = ['cbRegMessage', 'cbNotification']; // Ajoutez ici toutes les tables que vous voulez vider

    foreach ($tablesToClear as $table) {
        DB::table($table)->truncate(); // Supprime tout le contenu de chaque table
    }

    $data = DB::table('cbUserSession')
        ->select('cbUserName', 'CB_Type', 'cbSession')
        ->get();
        // Retourner la vue avec les données mises à jour et la base de données sélectionnée
        return view('database.result', compact('data', 'dbName'));
}

}
