<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mahanaim</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">
     <link rel="stylesheet" href="styles/style.css">
     <link rel="stylesheet" href="styles/contact.css">
    <link rel="stylesheet" href="styles/prestation.css">
    <link rel="stylesheet" href="styles/rdv.css">
    <link rel="stylesheet" href="styles/navigation.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/actualite.css">
     <link rel="shortcut icon" href="icons/hopital.png" type="image/x-icon">

     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
    <?php include "navigation.php"?>
    <section class="heroe">
        <div class="infoBien">
            <span class="titre-s">votre sante est notre priorite</span>
            <h2 class="titre">De vrai soin de sante pour des avenir meilleur</h2>
            <p class="paragraphe">
                Lorem ipsum dolor sit amet consectetur adipisicing 
                elit. Saepe vero nobis <br> voluptate nam. Ullam quia 
                doloribus dicta animi, nemo laboriosam ad ab sint <br>
                 recusandae vel <br>autem temporibus, veniam sit 
                 reprehenderit !
            </p>
            
            <div class="boxBtn">
                <button >Prendre un RDV</button>
                <button>Regarder nos videos</button>
            </div>
            <div class="boxicons">
                    <div class="icon_libele"><i class="fa-solid fa-user-doctor"></i> <div  class="libelleIcon">Docteur experimente</div></div> 
                    <div class="icon_libele"><i class="fa-sharp fa-solid fa-heart"></i><div class="libelleIcon">soin comfortable</div></div>  
                    <div class="icon_libele"><i class="fa-solid fa-headset"></i> <div class="libelleIcon">24/7 Support</div></div>  
                   
            </div>
        
    </section>
    <section class="SectionApropos">
        
        <div class="BoxApropos">
            <div class="imgAcceuil"></div>

            <div class="apropos">
                <h1> <span>A propos</span> de notre clinique medical</h1>
                <p class="textAPropos">Lorem ipsum dolor sit amet consectetur adipisicing elit.  <br> 
                    Sint expedita, nemo vero eligendi nam earum nostrum debitis
                     velit? Aspernatur eius dolorum ullam in repellendus <br>
                    exercitationem aliquid recusandae, et laborum non !</p>
                    <button class="btnplus"><a href="#">Voir plus</a> </button>
            </div>
           
        </div>
    </section>
    <section class="statApropos">
                <div class="boxStat">
                    <div class="stats">
                       <!-- <i class="fa-duotone fa-solid fa-users"></i> --> <span class="numberStat">+5,000</span><br> <span class="titleStat">Client herreux</span> 
                    </div>
                    <div class="stats">
                       <!-- <i class="fa-solid fa-user-doctor"></i> --> <span class="numberStat">+50</span><br> <span class="titleStat">Expert docteur</span>
                    </div>
                    <div class="stats">
                      <!--  <i class="fa-solid fa-star"></i>--> <span class="numberStat">60%</span><br><span class="titleStat">temoingnage</span>
                    </div>
                    <div class="stats"> <!--<i class="fa-solid fa-shield-heart"></i>--> <span class="numberStat">+15</span><br> <span class="titleStat">annee d'experience</span>
                 </div>
                </div>
                    
            
    </section>
    <section class="sectionprestation">
        <?php include_once "prestation.php"?>
        <div class="MorePrincipal">
            <a href="prestationPrin.php">voir plus</a>
         </div>
    </section>
    
    <section class="sectionDocteur">
    <?php  require_once "slide.php"?>
    </section>
    <section class="sectionRDV">
        <div class="bloc-rdv-contact"> 
            <?php  require_once "RDV.php"?>
         <div class="boxT">
            <h1>
                <span class="ecrire">Besoin d'information</span>  <br>
                Ecrivez-nous
             </h1>
         </div>
            
        <?php  require_once "contact.php"?>
        </div>
        
    </section>
    <?php include "actualite.php"?>
    <?php include "footer.php"?>
</body>
</html>