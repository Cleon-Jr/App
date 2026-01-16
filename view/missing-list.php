<?php
require_once "../config/database.php";


$db = new Database();
$conn = $db->Connect();
    
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Cleon Júnior - Developer" >
    <meta name="copyright" content="Cleon Júnior">

    <title>:: Pet Hub ::</title>

    <link rel="stylesheet" href="../assets/bootstrap-4.1.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/aos.css">
    <link rel="stylesheet" href="../assets/css/list-style.css">

</head>
<body>
    <div class="container-fluid">
        
        <nav class="navbar navbar-expand navbar-light fixed-top" role="navigation">
            <div class="navbar-brand"><img class="img-fluid" src="../assets/images/desaparecidos.png"></div>            

            <h5>Desaparecidos</h5>

            <a href="./home.php" class="btn btn-light ml-auto"><img src="../assets/images/back.png"></a>
            <a href="./frm_missing.php" class="btn btn-light" id="btnAdd"><img src="../assets/images/add.png"></a>            
        </nav>
        <br>                    

            <div class="col-md">
                <div class="card mx-auto">
                    <div class="card-body">                        
                            <img class="img-thumbnail mr-auto" src="../assets/images/desaparecidos.png">
                            <h4 class="float-right">
                                <span id="title">Totó Cachorrinho FDP</span><br>
                                <a href="">
                                    <span id="numberContact" class="text-muted float-right">(92) 982195800</span>
                                </a>
                                <br>
                                <a href="">
                                    <span id="numberContact" class="text-muted float-right">(92) 982195800</span>
                                </a>
                            </h4>

                            <p class="text-muted">
                                Olá, me chamo Fulano e meu cachorro desapareceu no último dia 18 de setembro as 20:00. por favor quem tiver visto
                                entrar em contato urgente por favor! Você vai receber uma ótima recompensa, ele é muiot importante para mim.                                
                            </p>                        
                    </div>
                </div>

                <div class="card mx-auto">
                    <div class="card-body">                        
                            <img class="img-thumbnail mr-auto" src="../assets/images/desaparecidos.png">
                            <h4 class="float-right">
                                <span id="title">Totó Cachorrinho FDP</span><br>
                                <a href="">
                                    <span id="numberContact" class="text-muted float-right">(92) 982195800</span>
                                </a>
                                <br>
                                <a href="">
                                    <span id="numberContact" class="text-muted float-right">(92) 982195800</span>
                                </a>
                            </h4>

                            <p class="text-muted">
                                Olá, me chamo Fulano e meu cachorro desapareceu no último dia 18 de setembro as 20:00. por favor quem tiver visto
                                entrar em contato urgente por favor! Você vai receber uma ótima recompensa, ele é muiot importante para mim.                                
                            </p>                        
                    </div>
                </div>

                <div class="card mx-auto">
                    <div class="card-body">                        
                            <img class="img-thumbnail mr-auto" src="../assets/images/desaparecidos.png">
                            <h4 class="float-right">
                                <span id="title">Totó Cachorrinho FDP</span><br>
                                <a href="">
                                    <span id="numberContact" class="text-muted float-right">(92) 982195800</span>
                                </a>
                                <br>
                                <a href="">
                                    <span id="numberContact" class="text-muted float-right">(92) 982195800</span>
                                </a>
                            </h4>

                            <p class="text-muted">
                                Olá, me chamo Fulano e meu cachorro desapareceu no último dia 18 de setembro as 20:00. por favor quem tiver visto
                                entrar em contato urgente por favor! Você vai receber uma ótima recompensa, ele é muiot importante para mim.                                
                            </p>                        
                    </div>
                </div>

            </div>
            <br><br>
        
    </div>
    



    <script type="text/javascript" src="../assets/js/jquery-3.4.1.min.js"></script>
    <script type="text/javascript" src="../assets/bootstrap-4.1.3-dist/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="../assets/js/aos.js"></script>

    <!-- <script type="text/javascript">
        AOS.init({
            duration: 1000
        });
    </script> -->
</body>
</html>