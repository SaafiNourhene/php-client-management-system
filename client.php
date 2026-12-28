<?php
class client
{
   
    public $ID_client;
    public $nom;
    public $prenom;
    public $age;
    public $ID_region;

  
    function __construct() {}

    
    private function connexion()
    {
        require_once('config.php');
        return new mysqli(db_host, db_user, db_password, db_database);
    }

    function insertClient()
    {
        $mysqli = $this->connexion();
        $req = "INSERT INTO client(nom, prenom, age, ID_region)
                VALUES ('$this->nom', '$this->prenom', $this->age, $this->ID_region)";
        $mysqli->query($req);
        $mysqli->close();
    }

    function listClients($recherche = "")
    {
        $mysqli = $this->connexion();
        $req = "SELECT c.*, r.libelle
                FROM client c, region r
                WHERE c.ID_region = r.ID_region
                AND (c.nom LIKE '%$recherche%' OR c.prenom LIKE '%$recherche%')";
        return $mysqli->query($req);
    }

    function getClient($id)
    {
        $mysqli = $this->connexion();
        $req = "SELECT * FROM client WHERE ID_client = $id";
        return $mysqli->query($req);
    }


    function modifierClient()
    {
        $mysqli = $this->connexion();
        $req = "UPDATE client
                SET nom='$this->nom', prenom='$this->prenom',
                    age=$this->age, ID_region=$this->ID_region
                WHERE ID_client = $this->ID_client";
        $mysqli->query($req);
        $mysqli->close();
    }

    function supprimerClient($id)
    {
        $mysqli = $this->connexion();
        $req = "DELETE FROM client WHERE ID_client = $id";
        $mysqli->query($req);
        $mysqli->close();
    }

   
    function listRegions()
    {
        $mysqli = $this->connexion();
        return $mysqli->query("SELECT * FROM region");
    }
}
?>