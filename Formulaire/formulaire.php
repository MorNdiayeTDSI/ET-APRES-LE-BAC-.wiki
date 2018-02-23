<!-- <?php



?> -->

<! DOCTYPE html>
<html>
    <head>
        <title>  </title>
        <META charset = "utf-8">
    </head>
    <style type="text/css">
   img{
    overflow:hidden;
    border-radius:50px;
    border-radius:50px;
    border-radius:50px;
    width:40px;
    height:40px;
}


   
    	input[type=text]{
    		background-color: white;
    		
    	  
    	}
    	fieldset{
    		margin-top: 80px;
           
    	  background-color: black;
    		border-radius: 20px;
    		width: 40%;
    	    height: 75%;
    	    text-align: center;
    		

    	}
    	fieldset img{
    		width: 60px;
    		height: 60px;
    		margin-top: -110px;
    		margin-bottom: 8px;
    	}
    	.champ{
    		width: 320px;
    		height: 50px;
    	}

    	
    	
    	input{
    		border-radius: 10px;
           background-color: white;
    	    padding-right: 30px;
           
    		
    	}
    	body{
    		margin: 0 auto;
        	background-image: url(image1.jpg); 
    		text-align: center;

    	}
    	

    	
    	


    </style>
    <body>
    	<center>
                
	        <form method = "POST" action = "traitement.php" >
	            <fieldset >
	            	<center>
                          <legend><h2><font color=white> Renseignez les informations suivantes </font></h2></legend>
                          <img src="image4.png">
	            	</center>
	               
	                <table >
	                	<p>
	                		<tr>
	                			<th>
	                				<label ><font color=white>Prenom</font></label>
	                			</th>
	                			
	                			<th>
	                				
	                				<input type="text" class="champ"   name="prenom" required="Veuillez remplir ce champs s'il vous plait" placeholder="Entrer votre prenom">
	                			
	                			</th>
	                		</tr>
	                	</p>
	                	<p >
	                		<tr>
	                			<th>
	                				<label ><font color=white>Nom</font></label>

	                			</th>
	                			<th>
	                				<input type="text" class="champ" name="nom" required="Veuillez remplir ce champs s'il vous plait" placeholder="Entrer votre nom" >

	                			</th>
	                		</tr>
	                	</p>
	                	<p>
	                		<tr>
	                			<th>
	                				<label ><font color=white>Ville</font></label>
                                     
	                			</th>
	                			<th>
	                				<input type="text" class="champ" name="ville" required="Veuillez remplir ce champs s'il vous plait"" placeholder="Entrer votre ville">
	                			
	                			</th>
	                		</tr>
	                	</p>
	                	<p">
	                		<tr>
	                			<th>
	                				<label ><font color=white>Adresse</font></label>

	                			</th>
	                			<th>
	                				<input type="text" class="champ"  name="adresse" required="Veuillez remplir ce champs s'il vous plait" placeholder="Entrer votre adresse" >
	                			</th>
	                		</tr>
	                	</p>
	                	<p>
	                		<tr>
	                			<th>
	                				<label ><font color=white>Code postale</font></label>

	                			</th>
	                			<th>
	                				<input type="text" class="champ" name="code" required="Veuillez remplir ce champs s'il vous plait" placeholder="votre code postale" >
	                			</th>
	                		</tr>
	                	</p>
	                </table>
	                  <p><input type = "submit" value = "Enregistrer"  name="save" /></p>
	            </fieldset>
	            
	         
	        </form>
   
    	</center>
	       
    </body>
</html>

