<?php
require_once('client.php');
$c = new client();

$recherche = isset($_POST['recherche']) ? $_POST['recherche'] : "";
$res = $c->listClients($recherche);
?>
<html>
<head><title>Liste des clients</title></head>
<body>

<form method="post" action="liste_client.php">
  Rechercher un client
  <input type="text" name="recherche" value="<?php echo $recherche; ?>">
  <input type="submit" value="OK">
</form>
<br>

<table border="1">
  <tr bgcolor="yellow">
    <th>Prénom</th><th>Nom</th><th>Age</th>
    <th>Region</th><th>modifier</th><th>supprimer</th>
  </tr>
  <?php
  while ($row = $res->fetch_assoc()) {
      echo "<tr>
              <td>$row[prenom]</td>
              <td>$row[nom]</td>
              <td>$row[age]</td>
              <td>$row[libelle]</td>
              <td><a href='edit_client.php?ID_client=$row[ID_client]'>modifier</a></td>
              <td><a href='supprimer.php?ID_client=$row[ID_client]'>supprimer</a></td>
            </tr>";
  }
  ?>
</table>
<br>
<a href="edit_client.php">Ajouter un client</a>
</body>
</html>