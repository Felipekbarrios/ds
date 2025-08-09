<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin: 0;
            font-family: arial;


        }

        #header{
            display: flex;
            width: 100%;
            height: 100px; 
            background-color: #4c45ad;
            margin: 0;
            align-items: center;
            



        }
        #taça{
            margin-left: 10px;
            height: 60px;
            width: 60px;
            




        }

        #paulistao{
            display: flex;
           
            color: white;
            font-family: arial;
            font-size: 25px;

        }

        #botoes{
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: 30px; 
        }

        .botao{
            background-color: #A1AEFF;
            margin: 0px 5px 0px 5px;
            border: none;
            width: 90px;
            height: 30px;
            cursor: pointer;



        }
        #titulo1{
            margin-top: 50px;
            display: flex;
            justify-content: center;  





        }

        .lista{
            margin-top: 50px;
            display: flex;
            justify-content: center; 
        }

        .imagens{
            justify
            width: 80px;
            height: 100px;
            margin-right: 40px;

        }






    </style>
</head>
<body>
    <div id="header">
        <img id="taça" src="../../img/taça.png" />
        <h1 id="paulistao">Campeonato paulista</h1>
    </div>
    <div id="botoes">
        <a href="http://127.0.0.1:8000/jogadores">
            <button class="botao">Paulista A2</button>
        </a>
        <a href="http://127.0.0.1:8000/jogadores">
            <button class="botao">Paulista A3</button>
        </a>    
        <a href="http://127.0.0.1:8000/jogadores">
            <button class="botao">Artilheiros</button>
        </a>    
        <a href="http://127.0.0.1:8000/jogadores">
            <button class="botao">Destaques</button>
        </a>    
        <a href="http://127.0.0.1:8000/jogadores">
            <button class="botao">Clique Aqui</button>
        </a>        
    </div>
    <h1 id="titulo1">Paulista A1</h1>
    <div>
        <ul class="lista">
            <p>CORINTHIANS</p>
            <img class="imagens" src="../../img/Corinthians.png" alt="">
            <p>PALMEIRAS</p>
            <img class="imagens" src="../../img/Palmeiras.png" alt="">
            <p>SANTOS</p>
            <img class="imagens" src="../../img/Santos.png" alt="">
            <p>SÃO PAULO</p>
            <img class="imagens" src="../../img/Saopaulo.png" alt="">
            <p>CORINTHIANS</p>
            <img class="imagens" src="../../img/taça.png" alt="">
            <p>CORINTHIANS</p>
            <img class="imagens" src="../../img/taça.png" alt="">
            <p>CORINTHIANS</p>
            <img class="imagens" src="../../img/taça.png" alt="">
            
        </ul>
        <ul class="lista">
            <p>CORINTHIANS</p>
            <img class="imagens" src="../../img/Corinthians.png" alt="">
            <p>PALMEIRAS</p>
            <img class="imagens" src="../../img/Palmeiras.png" alt="">
            <p>SANTOS</p>
            <img class="imagens" src="../../img/Santos.png" alt="">
            <p>SÃO PAULO</p>
            <img class="imagens" src="../../img/Saopaulo.png" alt="">
            <p>CORINTHIANS</p>
            <img class="imagens" src="../../img/taça.png" alt="">
            <p>CORINTHIANS</p>
            <img class="imagens" src="../../img/taça.png" alt="">
            <p>CORINTHIANS</p>
            <img class="imagens" src="../../img/taça.png" alt="">
            
        </ul>
    </div>
</body>
</html>