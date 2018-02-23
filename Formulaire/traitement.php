<?php

try 
{
	//connexion à la base de donnée
	require('connexion.php');
 $requete=$connect->prepare("INSERT INTO personne(PRENOM,NOM,VILLE,ADRESSE,CODE)
                          VALUES(?,?,?,?,?)"
                          );

	function securisation($info)
	{
		$info = trim($info);
		$info = stripcslashes($info);
		$info = strip_tags($info);
		return $info;

	
	
          }
          $nom = securisation($_POST['nom']);
          $prenom = securisation($_POST['prenom']);
          $adresse = securisation($_POST['adresse']);
          $ville = securisation($_POST['ville']);
          $code = securisation($_POST['code']);

  $requete->execute(array($prenom,$nom,$ville,$adresse,$code));
 
  if($requete){
     header('Location: Liste.php');
  }else{
     header('Location: erreur.php');
  }
         
}catch(PDOException $e){
  echo 'Erreur!!! '.$e->getMessage();
  echo 'Echec de la connexion avec la base de donnée';
}
?>

