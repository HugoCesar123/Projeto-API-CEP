 <form method='POST' action='/usuario'>
     <!-- Token de segurança contra ataques CSRF -->
     @csrf

     <!-- Campo para o nome do usuário -->
     Nome:<input type='text' name='nome'>
     <!-- Campo para email -->
     Email:<input type='text' name='email'>
     <!-- Campo de CEP (usado para buscar endereço automaticamente) -->
     CEP:<input type='text' id='cep' name='cep'>

     <!-- Campos que serão preenchidos automaticamente -->
     Rua:<input type='text' id='rua' name='rua' readonly>
     Bairro:<input type='text' id='bairro' name='bairro' readonly>
     Cidade:<input type='text' id='cidade' name='cidade' readonly>
     Estado:<input type='text' id='estado' name='estado' readonly>


     <!-- Botão para enviar o formulário -->
     <button type='submit'>Salvar</button>

 </form>

 <script>
     // Adiciona um evento quando o usuário sai do campo CEP (blur)
     document.getElementById('cep').addEventListener('blur', function() {
         // Remove tudo que não for número
         let cep = this.value.replace(/\D/g, '');
         // Verifica se o CEP tem 8 dígitos
         if (cep.length == 8) {
             // Faz requisição para a API do ViaCEP
             fetch(`https://viacep.com.br/ws/${cep}/json/`)
                 .then(r => r.json())
                 .then(d => {
                     // Se der erro (CEP inválido)
                     if (d.erro) {
                         alert('CEP inválido');
                         return;
                     }

                     // Preenche os campos automaticamente com os dados da API
                     document.getElementById('rua').value = d.logradouro;
                     document.getElementById('bairro').value = d.bairro;
                     document.getElementById('cidade').value = d.localidade;
                     document.getElementById('estado').value = d.uf;
                 });
         }
     });
 </script>