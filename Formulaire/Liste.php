<html>
<head>
	<title>les elements de la base de donnée</title>
	<META charset="utf-8"/>
</head>
<body>
   <?php
   try{
   	require('connexion.php');
   	$requete = $connect->query("SELECT * from personne");
   	?>
   	<table>
   	<tr>
   		<td colspan="5" >Liste inscrits</td>
   	</tr>
   	<p><tr>
   	    <th>ID</th>
   		<th>PRENOM</th>
   		<th>NOM</th>
   		<th>VILLE</th>
   		<th>ADRESSE</th>
   		<th>CODE</th>
   	</tr>
   	</p>

   	
   		<?php
     
             while($resultat = $requete->fetch()){
        ?>
                <tr>
              <p> <td><?php echo $resultat['ID']; ?></td>
                  <td><?php echo $resultat['PRENOM']; ?></td>
                  <td><?php echo $resultat['NOM'];  ?></td>
                  <td><?php echo $resultat['VILLE'];  ?></td>
                  <td><?php echo $resultat['ADRESSE'] ; ?></td>
                  <td><?php echo $resultat['CODE'];  ?>
                 </p>
                </tr>

        <?php
             }
         ?>
   		
    </table>
   	<?php
   }catch(PDOException $e){
   	     die('Erreur!!!'.$e->getMessage());
   }
   ?>
   
</body>
</html>