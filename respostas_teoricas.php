<?php
/**
 * RESPOSTAS DOS EXERCÍCIOS TEÓRICOS - POO
 */

echo "==================================================\n";
echo "EXERCÍCIOS DE APROPRIAÇÃO\n";
echo "==================================================\n\n";

echo "1. DIFERENÇA ENTRE PUBLIC E PRIVATE:\n";
echo "-----------------------------------\n";
echo "PUBLIC:  Acessível de QUALQUER LUGAR (fora e dentro da classe).\n";
echo "PRIVATE: Acessível APENAS DENTRO da própria classe.\n\n";

echo "   Exemplo:\n";
echo "   class Exemplo {\n";
echo "       public \$publico = 'Qualquer um vê';\n";
echo "       private \$privado = 'Só a classe vê';\n";
echo "   }\n";
echo "   \$obj = new Exemplo();\n";
echo "   echo \$obj->publico;  // ✅ Funciona\n";
echo "   echo \$obj->privado;  // ❌ Erro Fatal\n\n";

echo "2. O QUE ACONTECE SE TENTARMOS ACESSAR UM ATRIBUTO PRIVATE FORA DA CLASSE?\n";
echo "--------------------------------------------------------------------------\n";
echo "→ OCORRE ERRO FATAL (Fatal Error) em PHP.\n";
echo "→ O programa para de executar.\n";
echo "→ Mensagem típica: 'Cannot access private property...'\n\n";

echo "3. QUAL A FUNÇÃO DO CONSTRUTOR?\n";
echo "------------------------------\n";
echo "→ É um método ESPECIAL executado AUTOMATICAMENTE ao criar o objeto (new Classe()).\n";
echo "→ Serve para INICIALIZAR os atributos com valores iniciais.\n";
echo "→ Em PHP: public function __construct() { ... }\n\n";

echo "==================================================\n";
echo "EXERCÍCIOS DE APLICAÇÃO - CLASSE PRODUTO\n";
echo "==================================================\n\n";

class Produto {
    private $nome;
    private $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getPreco() {
        return $this->preco;
    }
}

// Criar dois objetos Produto
$produto1 = new Produto("Notebook", 3500.00);
$produto2 = new Produto("Mouse", 80.00);

echo "Produto 1:\n";
echo "  Nome: " . $produto1->getNome() . "\n";
echo "  Preço: R$ " . number_format($produto1->getPreco(), 2, ',', '.') . "\n\n";

echo "Produto 2:\n";
echo "  Nome: " . $produto2->getNome() . "\n";
echo "  Preço: R$ " . number_format($produto2->getPreco(), 2, ',', '.') . "\n\n";

echo "==================================================\n";
echo "DESAFIO PROFISSIONAL - VALIDAÇÃO DE CPF\n";
echo "==================================================\n\n";

echo "PERGUNTA: Onde a validação do CPF deve ficar?\n\n";
echo "✅ RESPOSTA CORRETA: NO SETTER (método setCpf)\n\n";
echo "JUSTIFICATIVA:\n";
echo "----------------------------------------\n";
echo "1. NO FORMULÁRIO (Front-end):\n";
echo "   - Pode ser burlado (usuário desativa JS, usa Postman, etc.)\n";
echo "   - Não garante integridade dos dados\n\n";
echo "2. DIRETO NO ATRIBUTO:\n";
echo "   - Atributos private não têm lógica, só guardam valor\n";
echo "   - Não é possível colocar validação num atributo\n\n";
echo "3. NO SETTER (Correto):\n";
echo "   - É o 'porteiro' que controla o que entra no atributo\n";
echo "   - Garante que NENHUM código (formulário, API, script)\n";
echo "     consiga salvar CPF inválido\n";
echo "   - Centraliza a regra de negócio em um só lugar\n";
echo "   - Princípio: 'Encapsulamento protege o estado do objeto'\n\n";

echo "EXEMPLO PRÁTICO:\n";
echo "----------------\n";

class Pessoa {
    private $cpf;

    public function setCpf($cpf) {
        // Remove formatação
        $cpfLimpo = preg_replace('/[^0-9]/', '', $cpf);

        // Validação simples (11 dígitos)
        if (strlen($cpfLimpo) !== 11) {
            echo "❌ CPF inválido: deve ter 11 dígitos!\n";
            return false;
        }

        // Verifica se não são todos iguais (ex: 111.111.111-11)
        if (preg_match('/^(\d)\1+$/', $cpfLimpo)) {
            echo "❌ CPF inválido: não pode ter todos dígitos iguais!\n";
            return false;
        }

        $this->cpf = $cpfLimpo;
        echo "✅ CPF válido salvo: " . $this->formatarCpf() . "\n";
        return true;
    }

    public function getCpf() {
        return $this->formatarCpf();
    }

    private function formatarCpf() {
        return substr($this->cpf, 0, 3) . '.' .
               substr($this->cpf, 3, 3) . '.' .
               substr($this->cpf, 6, 3) . '-' .
               substr($this->cpf, 9, 2);
    }
}

$pessoa = new Pessoa();

echo "Teste 1 - CPF válido:\n";
$pessoa->setCpf("12345678901");

echo "\nTeste 2 - CPF inválido (curto):\n";
$pessoa->setCpf("123");

echo "\nTeste 3 - CPF inválido (todos iguais):\n";
$pessoa->setCpf("11111111111");

echo "\nTeste 4 - Tentativa direta no atributo (não funciona):\n";
echo "// \$pessoa->cpf = 'invalido';  // ❌ Erro: private\n";

echo "\n==================================================\n";
echo "RESUMO DOS CONCEITOS APLICADOS\n";
echo "==================================================\n\n";
echo "✅ ENCAPSULAMENTO: Atributos private + getters/setters\n";
echo "✅ CONSTRUTOR: __construct() para inicialização\n";
echo "✅ GETTERS: Acesso controlado de leitura\n";
echo "✅ SETTERS: Acesso controlado de escrita COM VALIDAÇÃO\n";
echo "✅ MÉTODOS FUNCIONAIS: Comportamentos com verificação de estado\n";
echo "✅ REGRAS DE NEGÓCIO: No setter (ex: CPF, volume, bateria)\n\n";
echo "==================================================\n";