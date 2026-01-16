<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge, Chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

    <title>Document</title>

    <link rel="stylesheet" href="../assets/bootstrap-4.1.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/frm-style.css">

</head>
<body>
    
    <nav class="navbar navbar-expand navbar-light fixed-top" role="navigation">
        <div class="navbar-brand"><h5>Postando Desaparecimento</h5></div>

        <a href="./missing-list.php" class="btn btn-light ml-auto"><img src="../assets/images/cancel.png"></a>                
    </nav>
    <br>
    
    <div class="container-fluid">
        <form id="frm" class="mx-auto">
            <div class="form-row">
                <div class="form-group col-md">
                    <span class="float-right text-info">Campos obrigatórios</span>
                    <label>Nome*</label>
                    <input type="text" name="nome" class="form-control" placeholder="Informe o seu nome" value="">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label>Telefone*</label>
                    <input type="text" name="telefone" class="form-control" placeholder="Número para contato" value="">                    
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label>Whatsapp<a href=""> é o mesmo número</a></label>
                    <input type="text" name="whats" class="form-control" placeholder="Opcional" value="">                    
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md">
                    <label>Nome do Pet*</label>
                    <input type="text" name="pet" class="form-control" placeholder="Informe o nome do seu Pet" value="">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label>Espécie*</label>
                    <select name="especie" class="form-control">
                        <option value="">Selecione...</option>
                        <option value="Ave">Ave</option>
                        <option value="Canino">Canino</option>
                        <option value="Felino">Felino</option>
                        <option value="Peixe">Peixe</option>
                        <option value="Réptil">Réptil</option>
                        <option value="Roedor">Roedor</option>
                        <option value="Outros">Outros</option>
                    </select>                    
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md">
                    <label>Descrição da Ocorrência*</label>
                    <textarea name="ocorrencia" rows="3" class="form-control" placeholder="Resumidamente, descreva características e informações relevantes que o ajude a encontrar seu Pet."></textarea>
                    <span class="float-right text-success">Caracteres restantes: 100</span>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <button type="submit" class="btn btn-success">Enviar</button>
                </div>
            </div>            
        </form>
        <br><br>
    </div>


    <script type="text/javascript" src="../assets/js/jquery-3.4.1.min.js"></script>
    <script type="text/javascript" src="../assets/bootstrap-4.1.3-dist/js/bootstrap.min.js"></script>

</body>
</html>