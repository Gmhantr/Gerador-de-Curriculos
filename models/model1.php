<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerador de Currículo</title>

    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
    <link rel="stylesheet" href="../styles/formulario.css">

</head>

<body>

    <form action="../php/gerar_curriculo.php" method="POST">

<div id="forms">

<div id="container">
    
        <div id="data">
    <h2>Dados pessoais</h2>

    <label for="nome">Nome completo</label>
    <input 
        type="text" 
        id="nome"
        name="nome"
        placeholder="Digite seu nome completo"
        required
    >

    <label for="telefone">Telefone</label>
    <input 
        type="tel" 
        id="telefone"
        name="telefone"
        placeholder="(00) 00000-0000"
    >

    <label for="email">E-mail</label>
    <input 
        type="email" 
        id="email"
        name="email"
        placeholder="seuemail@email.com"
    >
        </div>

    <h2>Objetivo profissional</h2>

    <textarea
        id="objetivo"
        class="objetivo"
        name="objetivo"
        placeholder="Descreva seu objetivo"
        width="400px"
    ></textarea>


    <h2>Formação acadêmica</h2>

        <div id="formacoes">

            <div class="formacao">

            <label for="curso">Curso</label>
            <input
                type="text"
                id="curso"
                name="curso[]"
                placeholder="Ex.: Sistemas de Informação"
            >

            <label for="instituicao">Instituição</label>
            <input
                type="text"
                id="instituicao"
                name="instituicao[]"
                placeholder="Ex.: UNIPAR"
            >

            <label for="periodo">Período</label>
            <input
                type="text"
                id="periodo"
                name="periodo_inst[]"
                placeholder="Ex.: 2025 - 2028"
            >

        </div>

    </div>

    <button type="button" id="adicionarFormacao">
        +
    </button>


    <h2>Experiência profissional</h2>

            <div id="experiencias">

    </div>

    <button type="button" id="adicionarExperiencia">
        +
    </button>


<br>
    <button type="submit">
        Gerar currículo
    </button>

    </div>


</div>







    </form>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="../script/modelo1.js"></script>

</body>

</html>