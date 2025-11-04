<?php
       include("entête.php"); 
?>

        <!-- partie principale -->
        <section>
            <h2> Login </h2>
        <form action="connexion.php" method="POST">
            Identifiant : <input type="text" name="LOGIN" /><br>
            Passe : <input type="password" name="PASSE" /> <br>
            <input type="submit" name="Envoi" value="Se connecter">
        </form>
         </section>
         
<?php
    include("pieddepage.php");
?>