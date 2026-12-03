--  FILE CONTENENTE IL DDL DEL NOSTRO CASO STUDIO
--  CONTIENE LO SCHEMA LOGICO E IL CODICE SQL

--  Categorie(_Tipo_, Descrizione)
--  ModelliVeicoli(_CasaCostruttrice_, _Nome_, _Anno_)
--  Clienti(_Codice_, Tipo, PartitaIva, Indirizzo, Telefono, Mail, Sconto)
--  Fatture(_Numero_, _Anno_, FK_Cliente)
--  Articoli(_CodiceInterno_, Codice OE, Descrizione, Marca, Prezzo, Quantità, ScortaMinima, Scaffale, Email, FK_CategoriaVeicolo)
--  Comprende(_FK_Articolo_, _FK_Fattura_, Quantità, Prezzo)
--  Associa(_FK_Articolo_, _FK_ModelloVeicolo_)
--  Fornitori(_PartitaIva_, RagioneSociale, Indirizzo, Telefono, Email)
--  Rifornisce(_FK_Fornitore_, _FK_Articolo_, Prezzo, Tempo)
--  Ordini(_Numero_, DataEmmissione, Stato, FK_Fornitore)
--  Contiene(_FK_Ordine_, _FK_Articolo_, Quantità, Prezzo)

CREATE TABLE Categorie(
    Tipo VARCHAR(30) PRIMARY KEY,
    Descrizione VARCHAR(100) NOT NULL
);

CREATE TABLE ModelliVeicoli(
    CasaCostruttrice VARCHAR(30),
    Nome VARCHAR(30),
    Anno YEAR,

    PRIMARY KEY(CasaCostruttrice, Nome, Anno)
);

CREATE TABLE Clienti(
    Codice INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

);

CREATE TABLE Articoli(
    CodiceInterno INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    CodiceOE VARCHAR(20) NOT NULL,
    Descrizione VARCHAR(100) NOT NULL,
    Marca VARCHAR(20) NOT NULL,
    Prezzo DECIMAL(7,2) NOT NULL CHECK(Prezzo >= 0),
    Quantita SMALLINT UNSIGNED NOT NULL,
    ScortaMinima SMALLINT UNSIGNED NOT NULL CHECK(ScortaMinima < Quantita),
    Scaffale VARCHAR(10) NOT NULL,
    Ripiano VARCHAR(10) NOT NULL
);