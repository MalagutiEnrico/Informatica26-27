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
                case "visualizzaArticoliOrdine":
                    $db = new mysqli("localhost", "root", "root", "cs05_p73");

                    $query = "SELECT * FROM Ordini";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Numero</th>
                            <th scope="col">Data Emmisione</th>
                            <th scope="col">Stato</th>
                            <th scope="col">Fornitore</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['DataEmmisione'].'</td>
                            <td scope="row">'.$record['Stato'].'</td>
                            <td scope="row">'.$record['Fornitore'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="clienti.php?scelta=cancellaFattura&numero='.$record['Numero'].'&anno='.$record['Anno'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun cliente inserito');
                    }
                    $db->close();
                    break;

                case "formAggiungiArticoliOrdine":
                    $db = new mysqli("localhost", "root", "", "cs05_p73");
                    ?>
                    <form>
                        <div class="row">
                            <div class="col-4">
                                <h4>Articolo</h4>
                                <select class="form-select" id="inputCodiceArticolo" name="inputCodiceArticolo" maxlength="20" aria-describedby="inputGroup-sizing-default">
                                <?php
                                    $query = "SELECT CodiceOE FROM articoli";
                                    $risultato = $db->query($query);

                                    while($record = $risultato->fetch_assoc()){
                                        echo('<option value="'.$record['codiceInterno'].'">'.$record['CodiceOE'].'</option>');
                                    }
                                ?>
                            </div>
                            <div class="col-4">
                                <h4>Quantita</h4>
                                <input type="number" id="inputQuantita" name="inputQuantita" min="0" max="1000" required>
                            </div>
                            <div class="col-3">
                                <h4>Ordine</h4>
                                <input type="tel" class="form-control" id="inputTelefono" name="inputTelefono" maxlength="15" required aria-describedby="inputGroup-sizing-default">
                                <h4>Mail</h4>
                                <input type="email" class="form-control" id="inputMail" name="inputMail" maxlength="100" required aria-describedby="inputGroup-sizing-default">
                            </div>
                            <div class="col-3">
                                <h4>Sconto Percentuale</h4>
                                <input type="number" class="form-control" id="inputScontoPercentuale" name="inputScontoPercentuale" min="0" max="100" value="0" aria-describedby="inputGroup-sizing-default">
                            </div>
                            <input type="hidden" name="scelta" value="inserisciArticoliOrdine">                                
                            <button type="submit" class="btn btn-primary">Aggiungi informazioni</button>
                        </div>
                    </form>
                    <?php
                    $db->close();
                    break;
                
                case "inserisciArticoliOrdine":
                    $dataEmmissione = $_REQUEST['DataEmmisione'];
                    $stato = $_REQUEST['Stato'];
                    $fornitore = $_REQUEST['Fornitore'];

                    $db = new mysqli("localhost", "root", "root", "cs05_p73");
                    $query = "INSERT INTO ordini(DataEmmissione, Stato, Tempo) VALUES (?,?,?)";

                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("iss", $dataEmmissione, $stato, $fornitore);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuova data inserita correttamente</h3><h5>Verifica in Lista Date Spettacoli</div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova data</h3></div>');
                    $db->close();
                    break;
                
                case "cancellaInformazioniOrdine":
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
