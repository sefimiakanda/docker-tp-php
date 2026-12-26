<?php
$infos = [
    "Application" => "tp-docker-php",
    "Description" => "Application pédagogique PHP Apache",
    "Version déclarée (APP_VERSION)" => getenv("APP_VERSION") ?: "non définie",
    "Version de l'image (au build)" => getenv("IMAGE_VERSION") ?: "non définie",
    "Version PHP" => phpversion(),
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Informations</title>
  <style>body{font-family:Arial;margin:3rem;line-height:1.5} td,th{border:1px solid #ccc;padding:.4rem .8rem;text-align:left}</style>
</head>
<body>
  <h1>Informations sur l'application</h1>
  <table>
<?php foreach ($infos as $cle => $valeur): ?>
    <tr><th><?= htmlspecialchars($cle) ?></th><td><?= htmlspecialchars($valeur) ?></td></tr>
<?php endforeach; ?>
  </table>
  <p><a href="index.php">Retour à l'accueil</a></p>
</body>
</html>
