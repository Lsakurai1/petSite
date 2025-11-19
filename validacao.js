// validação do formulário de login
function validarLogin() {
    let email = document.querySelector("#email");
    let senha = document.querySelector("#senha");

    if (email.value.trim() === "") {
        alert("Por favor, informe seu email.");
        email.focus();
        return false;
    }

    if (!email.value.includes("@")) {
        alert("Email inválido!");
        email.focus();
        return false;
    }

    if (senha.value.trim() === "") {
        alert("Por favor, informe sua senha.");
        senha.focus();
        return false;
    }

    return true;
}


// validação do formulário de cadastro/edição de PET
function validarPet() {
    let nome = document.querySelector("#nome");
    let idade = document.querySelector("#idade");
    let descricao = document.querySelector("#descricao");

    if (nome.value.trim() === "") {
        alert("O nome do pet é obrigatório.");
        nome.focus();
        return false;
    }

    if (idade.value <= 0) {
        alert("A idade do pet deve ser maior que zero.");
        idade.focus();
        return false;
    }

    if (descricao.value.trim().length < 10) {
        alert("A descrição deve ter pelo menos 10 caracteres.");
        descricao.focus();
        return false;
    }

    return true;
}
