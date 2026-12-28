<?php
require_once('client.php');
$c = new client();


$id = ""; $nom = ""; $prenom = ""; $age = ""; $idr = "";


if (isset($_GET['ID_client'])) {
    $res = $c->getClient($_GET['ID_client']);
    $row = $res->fetch_assoc();
    $id     = $row['ID_client'];
    $nom    = $row['nom'];
    $prenom = $row['prenom'];
    $age    = $row['age'];
    $idr    = $row['ID_region'];
}


if (isset($_POST['editer'])) {
    $c->nom       = $_POST['nom'];
    $c->prenom    = $_POST['prenom'];
    $c->age       = $_POST['age'];
    $c->ID_region = $_POST['region'];

    if ($_POST['ID_client'] == "") {
        $c->insertClient();            // ajout
    } else {
        $c->ID_client = $_POST['ID_client'];
        $c->modifierClient();          // modification
    }
    header('Location: liste_client.php');
    exit();
}
?>
<html>
<head><title>edit_client</title></head>
<body>
<form method="post" action="edit_client.php">
  <h3 align="center">Ajout des clients</h3>


  <input type="hidden" name="ID_client" value="<?php echo $id; ?>">

  Nom du client : <input type="text" name="nom" value="<?php echo $nom; ?>"><br><br>
  Prénom du client : <input type="text" name="prenom" value="<?php echo $prenom; ?>"><br><br>
  Age du client : <input type="text" name="age" value="<?php echo $age; ?>"><br><br>

  Nom de la région :
  <select name="region">
    <option value="">choisir une région</option>
    <?php
    $regions = $c->listRegions();
    while ($r = $regions->fetch_assoc()) {
        $sel = ($r['ID_region'] == $idr) ? "selected" : "";
        echo "<option value='$r[ID_region]' $sel>$r[libelle]</option>";
    }
    ?>
  </select><br><br>

  <input type="submit" name="editer" value="editer">
  <input type="reset" value="Effacer">
</form>
</body>
</html>