<div class="Titre-ligue">
	<?php
		echo "Les ligues";
	?>
</div>
<?php
	echo $leMenuLigues;
?>
  <form method="get" action="index.php">
    <input type="hidden" name="m2lMP" value="Secretaire">
    <button type="submit" style="padding: 10px 20px; background-color: #0077cc; color: white; border: none; border-radius: 5px; cursor: pointer;">
        Gérer les ligues et clubs
    </button>
  </form>
