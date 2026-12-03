<?php
$titulo_pagina = 'Criar conta';
$auth_largura = '520px';
include 'includes/auth_top.php';
?>
            <h1>Criar conta</h1>
            <p class="lead">Leva menos de um minuto.</p>

            <form method="post" action="insereusuario.php">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="nome" class="form-label">Nome completo</label>
                        <input type="text" class="form-control" id="nome" name="nome" autocomplete="name" required>
                    </div>
                    <div class="col-md-6">
                        <label for="cpf" class="form-label">CPF</label>
                        <input type="text" class="form-control" id="cpf" name="cpf" required placeholder="000.000.000-00" maxlength="14" inputmode="numeric">
                        <div class="invalid-feedback">CPF inválido.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" class="form-control" id="telefone" name="telefone" required placeholder="(00) 00000-0000" maxlength="15" inputmode="tel" autocomplete="tel">
                    </div>
                    <div class="col-12">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" autocomplete="email" required>
                    </div>
                    <div class="col-md-6">
                        <label for="senha" class="form-label">Senha</label>
                        <div class="password-field">
                            <input type="password" class="form-control" id="senha" name="senha" autocomplete="new-password" required>
                            <button type="button" data-toggle-password="senha" aria-label="Mostrar senha"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="confirma_senha" class="form-label">Confirmar senha</label>
                        <input type="password" class="form-control" id="confirma_senha" name="confirma_senha" autocomplete="new-password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 mt-4">Criar conta</button>
            </form>

            <p class="text-center text-muted mt-4 mb-0">Já tem conta? <a href="index.php?menuop=login">Entrar</a></p>
<script>
        // Função de validação de CPF em JavaScript
        function validarCPF_JS(cpf) {
            cpf = cpf.replace(/\D/g, '');
            if (cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;
            let soma = 0, resto;
            for (let i = 1; i <= 9; i++) soma += parseInt(cpf.substring(i - 1, i)) * (11 - i);
            resto = (soma * 10) % 11;
            if ((resto === 10) || (resto === 11)) resto = 0;
            if (resto !== parseInt(cpf.substring(9, 10))) return false;
            soma = 0;
            for (let i = 1; i <= 10; i++) soma += parseInt(cpf.substring(i - 1, i)) * (12 - i);
            resto = (soma * 10) % 11;
            if ((resto === 10) || (resto === 11)) resto = 0;
            if (resto !== parseInt(cpf.substring(10, 11))) return false;
            return true;
        }

        // Função para aplicar máscara de telefone
        function mascaraTelefone(valor) {
            valor = valor.replace(/\D/g, "");
            valor = valor.replace(/^(\d{2})(\d)/g, "($1) $2");
            valor = valor.replace(/(\d)(\d{4})$/, "$1-$2");
            return valor;
        }

        // Função para aplicar máscara de CPF
        function mascaraCPF(valor) {
            valor = valor.replace(/\D/g, "");
            valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
            valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
            valor = valor.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
            return valor;
        }

        document.addEventListener("DOMContentLoaded", () => {
            const inputCPF = document.getElementById('cpf');
            const inputTelefone = document.getElementById('telefone');

            // Event listener para o campo de CPF
            inputCPF.addEventListener('input', () => {
                inputCPF.value = mascaraCPF(inputCPF.value);
                
                const cpfLimpo = inputCPF.value.replace(/\D/g, '');
                if (cpfLimpo.length === 11) {
                    if (validarCPF_JS(cpfLimpo)) {
                        inputCPF.classList.add('is-valid');
                        inputCPF.classList.remove('is-invalid');
                    } else {
                        inputCPF.classList.add('is-invalid');
                        inputCPF.classList.remove('is-valid');
                    }
                } else {
                    inputCPF.classList.remove('is-valid', 'is-invalid');
                }
            });

            // Event listener para o campo de Telefone
            inputTelefone.addEventListener('input', () => {
                inputTelefone.value = mascaraTelefone(inputTelefone.value);
            });
        });
    </script>
<?php include 'includes/auth_bottom.php'; ?>
