<?php
require_once('client.php');
$c = new client();

if (isset($_GET['ID_client']) && $_GET['ID_client'] != "") {
    $c->supprimerClient((int)$_GET['ID_client']);
}

header('Location: liste_client.php');
exit();
?>