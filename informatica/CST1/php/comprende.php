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
                case "visualizzaInformazioniFattura":
                    $numero = $_REQUEST['numero'];
                    $anno = $_REQUEST['anno'];

                    $db = new mysqli("localhost", "root", "", "cs05_p73");

                    $query = "SELECT * FROM Comprende WHERE Numero=$numero AND anno=$anno";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Articolo</th>
                            <th scope="col">Fattura</th>
                            <th scope="col">Quantita</th>
                            <th scope="col">Prezzo</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['Articolo'].'</td>
                            <td scope="row">'.$record['Fattura'].'</td>
                            <td scope="row">'.$record['Quantita'].'</td>
                            <td scope="row">'.$record['Prezzo'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" id="btnEliminaInformazioniFattura" href="ordine.php?scelta=cancellaOrdine&numero='.$record['Numero'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" id="btnInserisciInformazioniFattura" href="contiene.php?scelta=formAggiungiInformazioniFattura&codiceOrdine='.$record['Ordine'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun elemento inserito');
                    }
                    $db->close();
                    break;

                case "formAggiungiInformazioniFattura":
                    $db = new mysqli("localhost", "root", "", "cs05_p73");
                    ?>
                    //form di oglio
                    <?php
                    $db->close();
                    break;
                
                case "inserisciInformazioniFattura":
                    $quantita = $_REQUEST['inputQuantita'];
                    $prezzo;

                    $db = new mysqli("localhost", "root", "", "cs05_p73");
                    $queryPrezzo = "SELECT Prezzo FROM Articoli WHERE CodiceInterno=";

                    $query = "INSERT INTO comprende(Articolo, Fattura, AnnoFattura, Quantità, Prezzo) VALUES (?,?,?,?,?)";

                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("iiiid", $dataEmmissione, $stato, $fornitore);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuova data inserita correttamente</h3><h5>Verifica in Lista Date Spettacoli</div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova data</h3></div>');
                    $db->close();
                    break;
                
                case "cancellaOrdine":
                    $numero = $_REQUEST['numero'];

                    $db = new mysqli("localhost", "root", "root", "cs05_p73");
                    $query = "DELETE FROM ordini WHERE Numero=?";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("i", $codice);

                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Ordine Cancellato</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione fatture</h3></div>');
                    $db->close();
                    break;
                
                default:
                    echo('<div class="alert alert-warning text-center"><h3>ERRORE nella scelta</h3></div>');
            }
        ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>