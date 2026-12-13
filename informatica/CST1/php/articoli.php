<!doctype html>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Gestione Magazzino</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    </head>
    <body>
        <?php
            $scelta;

            if($_REQUEST['scelta'])
                $scelta = $_REQUEST['scelta'];
            else
                $scelta = null;
            
            switch($scelta){
                case "visualizzaArticoli":
                    $db = new mysqli("localhost", "root", "", "cs05_p73");

                    $query = "SELECT * FROM articoli";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">CodiceInterno</th>
                            <th scope="col">CodiceOE</th>
                            <th scope="col">Descrizione</th>
                            <th scope="col">Marca</th>
                            <th scope="col">Prezzo</th>
                            <th scope="col">Quantita</th>
                            <th scope="col">ScortaMinima</th>
                            <th scope="col">Scaffale</th>
                            <th scope="col">Ripiano</th>
                            <th scope="col">Azioni</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['CodiceInterno'].'</td>
                            <td scope="row">'.$record['CodiceOE'].'</td>
                            <td scope="row">'.$record['Descrizione'].'</td>
                            <td scope="row">'.$record['Marca'].'</td>
                            <td scope="row">'.$record['Prezzo'].'</td>
                            <td scope="row">'.$record['Quantita'].'</td>
                            <td scope="row">'.$record['ScortaMinima'].'</td>
                            <td scope="row">'.$record['Scaffale'].'</td>
                            <td scope="row">'.$record['Ripiano'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="articoli.php?scelta=cancellaArticolo&Codice='.$record['CodiceInterno'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun Articolo inserito');
                    }
                    $db->close();
                    break;

                case "formNuoviArticoli":
                    //form di oglio
                    break;

                case "inserisciArticoli":
                    $codiceOE = $_REQUEST['inputCodiceOE'];
                    $descrizione = $_REQUEST['inputDescrizione'];
                    $marca = $_REQUEST['inputMarca'];
                    $prezzo = $_REQUEST['inputPrezzo'];
                    $quantita = $_REQUEST['inputQuantita'];
                    $scortaMinima = $_REQUEST['inputScortaMinima'];
                    $scaffale = $_REQUEST['inputScaffale'];
                    $tipo = $_REQUEST['inputTipo'];
                    $codiceFiscale = $_REQUEST['inputCodiceFiscale'];
                    $partitaIva = $_REQUEST['inputPartitaIva'];
                    $indirizzo = $_REQUEST['inputIndirizzo'];
                    $telefono = $_REQUEST['inputTelefono'];
                    $mail = $_REQUEST['inputMail'];
                    $ripiano = $_REQUEST['inputRipiano'];

                    $query = "INSERT INTO articoli(CodiceOE, Descrizione, Marca, Prezzo, Quantita, ScortaMinima, Scaffale, Ripiano) VALUES (?,?,?,?,?,?,?,?)"
                    $richiesta = db->prepare($query);
                    $richiesta = bind_param("sssdiiss", $codiceOE, $descrizione, $marca, $prezzo, $quantita, $scortaMinima, $scaffale, $ripiano);
                    if($richiesta->execute()){
                        echo('<div class="alert alert-success text-center"><h3>Nuova data inserita correttamente</h3><h5>Verifica in Lista Date Spettacoli</div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova data</h3></div>');
                    $db->close();
                    }
                    break;

                case "eliminaArticolo":
                    $codice = $_REQUEST['Codice']
                    $db = new mysqli("localhost", "root", "", "cs05_p73");

                    $query = "DELETE FROM articoli WHERE CodiceInterno=?";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("i", $codice);
                    
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Data spettacolo cancellata</h3><h5>Verifica in Lista Date Spettacoli</div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione data</h3></div>');
                    $db->close();
                    break;
            }
        ?>    

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
