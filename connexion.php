<?php
       include("entête.php"); 
?>

        <!-- partie principale -->
        <section>
            <h2> Login </h2>
            <?php 
            if (isset($_REQUEST['LOGIN'])) { 
                $identifiant = htmlspecialchars($_REQUEST['LOGIN']);
                $_SESSION['login'] = $identifiant;
                echo "<p>$identifiant</p>";
                echo "<p>Bonjour Aickel !</p>";
            } else {
                echo "<p>Aucun identifiant fourni.</p>";
            }
            ?>
         </section>
         
<?php
    include("pieddepage.php");
?>
