function validar () {
    let nomeItem = document.querySelector("input[name='nomeItem']");
    let descricao = document.querySelector("input['name=descricao']");

    if (nomeItem.value.trim() ==="" || descricao.value.trim() === "") {
        alert("Preencha todos os campos!");
        return false;
    }

    return true;
}