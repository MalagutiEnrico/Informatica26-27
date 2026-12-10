<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Gestione Magazzino</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    </head>
    <body>
        <?php
            $scelta;

            if(isset($_REQUEST['scelta']))
                $scelta = $_REQUEST['scelta'];
            else
                $scelta = null;

            switch($scelta){
                case "visualizzaFornitori":
                    $db = new mysqli("localhost", "root", "root", "cs02_p73");

                    $query = "SELECT * FROM fornitori";
                    $risultato = db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Partita Iva</th>
                            <th scope="col">Ragione Sociale</th>
                            <th scope="col">Indirizzo</th>
                            <th scope="col">Telefono</th>
                            <th scope="col">Email</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                                <tr scope="row">'.risultato['PartitaIva'].'</tr>
                                <tr scope="row">'.risultato['RagioneSociale'].'</tr>
                                <tr scope="row">'.risultato['Indirizzo'].'</tr>
                                <tr scope="row">'.risultato['Telefono'].'</tr>
                                <tr scope="row">'.risultato['Mail'].'</tr>
                            ');
                        }
                        echo('</tbody></table>');
                    }
                    else{
                        echo('Nessun fornitore presente');
                    }
                    break;
                default:
                    echo('Scelta effettuata non valida');
            }

            $db->close();
        ?>
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    </body>
</html>