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

            if($_REQUEST['scelta'])
                $scelta = $_REQUEST['scelta'];
            else
                $scelta = null;

            switch($scelta){
                case "visualizzaClienti":
                    $db = new mysqli("localhost", "root", "root", "clienti");

                    $query = "SELECT * FROM clienti";
                    $risultato = $db->query($query);

                    if($risultato->num_rows() > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Codice</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Codice Fiscale</th>
                            <th scope="col">Partita Iva</th>
                            <th scope="col">Indirizzo</th>
                            <th scope="col">Telefono</th>
                            <th scope="col">Mail</th>
                            <th scope="col">Sconto Percentuale</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch()){
                            echo('
                            <tr scope="row">'.risultato['Codice'].'</tr>
                            <tr scope="row">'.risultato['Tipo'].'</tr>
                            <tr scope="row">'.risultato['CodiceFiscale'].'</tr>
                            <tr scope="row">'.risultato['PartitaIva'].'</tr>
                            <tr scope="row">'.risultato['Indirizzo'].'</tr>
                            <tr scope="row">'.risultato['Telefono'].'</tr>
                            <tr scope="row">'.risultato['Mail'].'</tr>
                            <tr scope="row">'.risultato['ScontoPercentuale'].'</tr>
                            ');
                        }
                    }
                    else{
                        echo('Nessun cliente inserito');
                    }
                    $db->close();
                    break;
                case "formNuoviClienti":
                    ?>
                    //ci vuole il form
                    <?php
                    break;
                case "inserisciNuoviClienti":
                    $tipo = $_REQUEST['inputTipo'];
                    $codiceFiscale = $_REQUEST['inputCodiceFiscale'];
                    $

                    $db = new mysqli("localhost", "root", "root", "clienti");
            }
        ?>
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    </body>
</html>