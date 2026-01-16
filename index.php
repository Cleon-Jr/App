<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Cleon Júnior - Developer" >
    <meta name="copyright" content="Cleon Júnior">

    <title>:: Pet Hub Versão V05.2026 ::</title>
    
    <link rel="shortcut icon" href="./images/icon.png">
    <link rel="stylesheet" href="assets/bootstrap-4.1.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/aos.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
</head>
<body onload="calcHeight();">
    

    <!-- <div class="container" id="header-div">
        <div class="card d-block mr-auto"> -->
            <!-- <img class="img-fluid mx-auto d-block" src="images/Logo-trsp.png"> -->
            <!-- <h5></h5>Para quem ama os animais!</h5>
        </div>
                
    </div> -->
    
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <img class="img-fluid mx-auto d-block" src="assets/images/Logo-trsp.png">
            </div>
            <div class="col-md">
                <h3>Pet Hub | A plataforma para quem ama os animais.</h3>
                <p class="text-muted">Aqui você poderá fazer <strong>denúncias</strong> sobre maus tratos a animais, postar e ajudar a encontrar
                animais desaparecidos, além de pesquisar sobre <strong>Pet Shops</strong> e <strong>Clínicas Veterinárias</strong>.</p>                
            </div>            
        </div>
        <hr class="mx-auto">
        <br>
    </div>
    
    <iframe src="./view/home.php" width="100%" frameborder="no" height="1" scrolling="no" id="myFrame" name="myframe" onload="calcHeight();"></iframe>
    
    

    <footer class="container-fluid text-center">
        <span class="text-white">Copyright &copy; Pet Hub 2021 - todos os direitos reservados.</span>
    </footer>

    <script type="text/javascript" src="assets/js/jquery-3.4.1.min.js"></script>    
    <script type="text/javascript" src="assets/bootstrap-4.1.3-dist/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/js/aos.js"></script>    


    <!-- Ajuste da altura do iframe -->
    <script type="text/javascript">
            function calcHeight(){
                var the_height = 0;
                the_height = document.getElementById('myFrame')
                .contentWindow.document.body.scrollHeight;
                document.getElementById('myFrame').height = the_height;                
            }
    </script>    


    <!-- <script type="text/javascript">
        AOS.init({
            duration: 1000
        });
    </script> -->
    
</body>
</html>