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
                $scelta = NULL;

            switch($scelta){
                case "visualizzaFornitori":
                    $db = new mysqli("localhost", "root", "", "cs05_p73");

                    $query = "SELECT * FROM fornitori";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Partita IVA</th>
                            <th scope="col">Ragione Sociale</th>
                            <th scope="col">Indirizzo</th>
                            <th scope="col">Telefono</th>
                            <th scope="col">Mail</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['PartitaIva'].'</td>
                            <td scope="row">'.$record['RagioneSociale'].'</td>
                            <td scope="row">'.$record['Indirizzo'].'</td>
                            <td scope="row">'.$record['Telefono'].'</td>
                            <td scope="row">'.$record['Mail'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="fornitori.php?scelta=cancellaFornitore&partitaIva='.$record['PartitaIva'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun cliente inserito');
                    }
                    $db->close();
                    break;

                case "formNuovoFornitore":
                    //form di oglio
                    break;

                case "inserisciFornitore":
                    $partitaIva = $_REQUEST['inputPartitaIva'];
                    $ragioneSociale = $_REQUEST['inputRagioneSociale'];
                    $indirizzo = $_REQUEST['inputIndirizzo'];
                    $telefono = $_REQUEST['inputTelefono'];
                    $mail = $_REQUEST['inputMail'];

                    $db = new mysqli("localhost", "root", "", "cs05_p73");

                    $query = "INSERT INTO fornitori(PartitaIva, RagioneSociale, indirizzo, telefono, mail) VALUES (?,?,?,?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("sssss", $partitaIva, $ragioneSociale, $indirizzo, $telefono, $mail);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuova data inserita correttamente</h3><h5>Verifica in Lista Date Spettacoli</div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova data</h3></div>');
                    $db->close();
                    break;

                case "eliminaFornitore":
                    $partitaIva = $_REQUEST['PartitaIva'];
                    $db = new mysqli("localhost", "root", "", "cs05_p73");

                    $query = "DELETE FROM clienti WHERE PartitaIva=?";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("i", $partitaIva);
                    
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
