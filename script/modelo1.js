$("#adicionarFormacao").click(function () {
  $("#formacoes").append(`

        <div class="formacao">

            <label>Curso</label>

            <input
                type="text"
                name="curso[]"
                placeholder="Ex.: Sistemas de Informação"
            >

            <label>Instituição</label>

            <input
                type="text"
                name="instituicao[]"
                placeholder="Ex.: UNIPAR"
            >

            <label>Período</label>

            <input
                type="text"
                name="periodo_inst[]"
                placeholder="Ex.: 2025 - 2028"
            >

        </div>

    `);
});

$("#adicionarExperiencia").click(function () {
  $("#experiencias").append(`



        <div class="experiencia">

            <label for="periodo">Periodo</label>
            <input
                type="text"
                id="periodo"
                name="periodo_empre[]"
                placeholder="Ex.: 2014-2020"
            >

            <label for="empresa"> Empresa </label>
            <input
                type="text"
                id="empresa"
                name="empresa[]"
                placeholder="Ex.: Umaflex"
            >

            <label for="desc">Descrição</label>
            <input
                type="text"
                id="desc"
                name="desc[]"
                placeholder="Ex.: Opcional "
            >

        </div>


    `);
});
