1. O método GET não deve ser usado para exclusão por ser uma operação segura de leitura; robôs de busca seguem links GET e poderiam apagar dados acidentalmente.

2. Idempotência significa que repetir a mesma requisição produz o mesmo resultado; o PUT é idempotente pois substitui o recurso de forma fixa, enquanto o POST cria um novo registro a cada envio.

3. As 7 ações canônicas do Resource Controller são index (listar), create (formulário de criação), store (salvar), show (detalhar), edit (formulário de edição), update (atualizar) e destroy (excluir).

4. O Service Container do Laravel entrega a classe Request automaticamente usando reflexão para identificar a tipagem do parâmetro no controller e injetar a instância pronta.

5. Formulários HTML suportam apenas GET e POST; o Laravel contorna isso usando a falsificação de método através de um campo oculto _method que define o verbo desejado (PUT ou DELETE).

6. O CSRF é um ataque onde um site malicioso força o navegador do usuário a enviar requisições não autorizadas usando sua sessão ativa, e a diretiva @csrf impede isso gerando um token secreto único para validar cada formulário.

7. Os métodos de restrição servem para validar o formato dos parâmetros da URL por expressão regular, e o Laravel retorna o código de status HTTP 404 (Not Found) quando o formato é violado.

8. As vantagens de usar route() são facilitar a manutenção ao alterar URLs em um só lugar e garantir o desacoplamento entre a estrutura de rotas da aplicação e as visões.

9. Manter a validação enxuta no controller evita que a classe acumule regras de negócio complexas, preserva a responsabilidade única e melhora a legibilidade e testabilidade do código.

10. O comando route:list auxilia a equipe listando visualmente todas as rotas registradas, seus métodos HTTP, URIs, nomes, controllers associados e middlewares aplicados na aplicação.