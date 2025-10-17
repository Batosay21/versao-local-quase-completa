<?php
// REDIRECIONAMENTO FORTE PARA HTTPS - COLOCAR NO TOPO ABSOLUTO
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    $redirect_url = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . $redirect_url);
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Resultados: </title>
    <link rel="icon" href="SafeLinks_Favicon_Logo.png" type="image/png">

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="navBarStyle.css">
    <!-- <link rel="stylesheet" href="tutorial.css"> -->
    <link rel="stylesheet" href="searchInput_searchButtonsStyle.css">
    <link rel="stylesheet" href="resultadosProdutos.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 

</head>
<body>

  <nav class="navBarElemento" id="navBarElementoId"> 
    <div class="navBarContainer"> 
    <div class="navBarLogo" id="navBarLogoId"><a href="index.php"> SafeLinks </a></div> 
        <ul class="navBarLinks" id="navBarLinksId"> 
          <li id="usuarioLoginLi"><a href="homePageLogin_Conteudo/logi.php"><i class="fas fa-user"></i> Usuário </a></li> 
          <li><a href="#"><i class="fa fa-bell" id="notificacoesIcone"></i> Notificações </a></li> 
          <li><a href="sobre.php"><i class="fa-solid fa-circle-info"></i> Sobre </a></li> 
          <li><a href="dicas.php"><i class="fa-solid fa-lightbulb"></i> Dicas </a></li>
          <li class="modoEscuroClaroElemento" id="modoEscuroClaroElementoId"><i class="fas fa-moon"></i></li> 
        </ul>
        <div class="menuHamburguerElemento" id="menuHamburguerElementoId"> 
          <i class="fas fa-bars"></i> 
        </div>
    </div>
  </nav> 




    <!-- <div class="homePageBlurEffect" id="homePageBlurEffectID"></div>
    <div class="tutorialBoxes" id="tutorialBoxesID" >
        <div class="tutorialBoxesCloseIcone">
        <h5> 1/4 </h5>
        <i class="fa light fa-xmark"></i>
        </div>
        <div class="tutorialBoxesImagensStyles">
        <img src="homePageTutoriais_GIFs\Tutorial01.gif">
        </div>
        <p> Caixas de tutorial vão seguir esse padrão! </p>
        <div class="tutorialBoxesButtonsDiv">
        <button class="tutorialBoxesButtons"> Mais Tarde </button>
        <button class="tutorialBoxesButtons"> Próximo </button>
        </div>
    </div> -->

    



  <div class="searchInput_searchButtonsDiv" id="searchInput_searchButtonsDivId">
    <div class="searchInputDiv" id="searchInputDivId">
      <input type="text" class="searchInput" id="searchInputId" autocomplete="off" placeholder="Entre com a URL de um site">
        <button class="searchButton" id="searchButtonId" aria-label="Search">
          <i class="material-icons" id="searchButtonIcon">search</i>
        </button>
        <button class="voiceSearch" id="voiceSearchId" aria-label="VoiceSearch">
          <i class="material-icons" id="voiceSearchIcon">mic</i>
        </button>
    </div>

    <br>
    
    <div class="searchOpcoes">
      <button class="searchOpcoesButtons" id="limparTexto">
        <i class="fas fa-eraser"></i> Limpar
      </button>
      <button class="searchOpcoesButtons" id="acessarHistorico">
        <i class="fas fa-history"></i> Histórico
      </button>
    </div>
  </div>
    




    
<!-- resultadosProdutos.html -->
<div class="filtrosContainer" id="filtrosContainerID" style="opacity: 1; visibility: visible;">
    <div class="filtros-header">
        <h3>Filtros</h3>
    </div>
    <div class="filtros-content">
        <div class="filtro-grupo">
            <label>Lojas:</label>
            <div class="filtro-lojas-input-container">
              <div class="filtro-input">
                <input type="text" id="filtroLojasInput" placeholder="Digite o nome da loja..." >
                </div>
                <div class="lojas-sugestoes" id="lojasSugestoes"></div>
            </div>
            <div class="lojas-checkboxes" id="lojasCheckboxes"></div>
        </div>
        
        <div class="filtro-grupo">
            <label>Categoria:</label>
            <div class="filtro-select">
            <select id="filtroCategorias">
                <option value="todos">Todas as categorias</option>
                <option value="eletronicos">Eletrônicos</option>
                <option value="roupas">Roupas</option>
                <option value="casa">Casa e Decoração</option>
                <option value="livros">Livros</option>
                <option value="esportes">Esportes</option>
                <option value="beleza">Beleza</option>
                <option value="automotivo">Automotivo</option>
            </select>
            </div>
        </div>
        
        <div class="filtro-botoes">
            <button id="aplicarFiltrosBtn" class="filtro-btn aplicar">Aplicar Filtros</button>
            <button id="limparFiltrosBtn" class="filtro-btn limpar">Limpar Filtros</button>
        </div>
    </div>
</div>
    




       <div class="resultadosProdutosDiv" id="resultadosProdutosDivID"> <!-- RESULTADOS PRODUTOS: CATÁLOGO DE PRODUTOS -->
        <a href="" class="resultadosProdutosA" id="resultadosProdutosAID"> <!-- RESULTADOS PRODUTOS: PRODUTOS, LINKS -->
            <li class="resultadosProdutosLi" id="genericoLi" style="display: none;"> <!-- RESULTADOS PRODUTOS: PRODUTOS -->
                <img src="" alt="" class="resultadosProdutosLiImg" id="resultadosProdutosLiImgID"> <!-- RESULTADOS PRODUTOS: PRODUTOS, THUMBNAILS -->
                <h1 class="liProdutosTitulos" id="genericoH1" style="display: none;"></h1> <!-- RESULTADOS PRODUTOS: PRODUTOS, TÍTULOS -->
                <h2 class="liProdutosPrecos" id="genericoH2" style="display: none;"></h2> <!-- RESULTADOS PRODUTOS: PRODUTOS, PREÇOS -->
                <img class="liProdutosIconesImagens" id="genericoIconeImagem" style="display: none;"></img> <!-- RESULTADOS PRODUTOS: PRODUTOS, ÍCONES -->
                <p class="liProdutosLojasNomes" id="liProdutosLojasNomesP"></p> <!-- RESULTADOS PRODUTOS: PRODUTOS, NOME DAS LOJAS -->
            </li>
        </a>
        <ul class="resultadosProdutosUl" id="resultadosProdutosUlID"> <!-- RESULTADOS PRODUTOS: BARRA DE LOJAS, LISTA DE PRODUTOS -->
        </ul>
    </div>





    <script src="script.js"></script>
    <script src="resultadosProdutos.js" type="module"></script>

    <script src="theme.js"></script>

    <!-- <script src="tutorial_resultadosProdutos.js"></script>
    <script src="tutorial.js"></script> -->

    <script src="campoDePesquisa_URL_Produtos.js"></script>

  </body>
</html>