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
                    <form>
                        <div class="row">
                            <div class="col-3">
                                <h4>Tipo</h4>
                                <input type="text" class="form-control" id="inputTipo" name="inputTipo" maxlength="30" required aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Indirizzo</h4>
                                <input type="text" class="form-control" id="inputIndirizzo" name="inputIndirizzo" maxlength="30" required aria-describedby="inputGroup-sizing-default">
                            </div>
                            <div class="col-3">
                                <h4>Codice Fiscale</h4>
                                <input type="text" class="form-control" id="inputCodiceFiscale" name="inputCodiceFiscale" minlength="16" maxlength="16" aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Partita IVA</h4>
                                <input type="text" class="form-control" id="inputPartitaIva" name="inputPartitaIva" maxlength="20" aria-describedby="inputGroup-sizing-default">
                            </div>
                            <div class="col-3">
                                <h4>Telefono</h4>
                                <input type="tel" class="form-control" id="inputTelefono" name="inputTelefono" maxlength="15" required aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Mail</h4>
                                <input type="email" class="form-control" id="inputMail" name="inputMail" maxlength="100" required aria-describedby="inputGroup-sizing-default">
                            </div>
                            <div class="col-3">
                                <h4>Sconto Percentuale</h4>
                                <input type="number" class="form-control" id="inputScontoPercentuale" name="inputScontoPercentuale" min="0" max="100" value="0" aria-describedby="inputGroup-sizing-default">
                            </div>
                        </div>
                    </form>
                    <?php
                    break;
                case "inserisciNuoviClienti":
                    $tipo = $_REQUEST['inputTipo'];
                    $codiceFiscale = $_REQUEST['inputCodiceFiscale'];
                    $partitaIva = $_REQUEST['inputPartitaIva'];
                    $indirizzo = $_REQUEST['inputIndirizzo'];
                    $telefono = $_REQUEST['inputTelefono'];
                    $mail = $_REQUEST['inputMail'];
                    $sconto = $telefono = $_REQUEST['inputScontoPercentuale'];

                    $db = new mysqli("localhost", "root", "root", "clienti");

                    $query = "INSERT INTO clienti(tipo, codiceFiscale, partitaIva, indirizzo, telefono, mail, sconto) VALUES (?,?,?,?,?,?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta = $db->bind_param("ssssssi", $tipo, $codiceFiscale, $partitaIva, $indirizzo, $telefono, $mail, $sconto);
            }
        ?>
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    </body>
</html>