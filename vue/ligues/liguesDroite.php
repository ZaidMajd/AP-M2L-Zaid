<link rel="stylesheet" href="m2l.css">

<?php 

echo "<div class='la-ligue'>";
echo "<div class='le-nom'>";
echo "Nom : <br>" . $ligueActive->getNomLigue();
echo "</div>";

echo "<div class='la-description'>";
echo "Descriptif : <br>" . $ligueActive->getDescriptif() ;
echo "</div>";

echo "<div class='le-site'>";
echo "Site : <br> <a href='" . $ligueActive->getSite() . "' target='_blank'>" . $ligueActive->getSite() . "</a>";
echo "</div>";
echo "</div>";


include_once('controleur/controleurClubs.php');

