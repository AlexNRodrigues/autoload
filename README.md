# 🚀 Exemplo de Autoload PSR-4 com Namespaces

Este é um projeto de demonstração que ilustra o uso da função `spl_autoload_register()` em PHP seguindo o padrão **PSR-4** com **namespaces**, utilizando a estrutura de diretórios **`/src/`** como em projetos profissionais.

## 📋 Descrição

A aplicação simula uma **loja virtual simples** com gerenciamento de produtos, clientes, carrinho de compras, usuários e conexão com banco de dados. O foco principal é demonstrar como o autoload PSR-4 funciona na prática com namespaces organizados em uma arquitetura profissional.

## 🗂️ Estrutura do Projeto

```
/projeto/
│
├── /src/
│   ├── Database/
│   │   └── Conexao.php       # Gerencia conexão com BD (App\Database\Conexao)
│   └── Modelos/
│       ├── Cliente.php       # Gerencia clientes (App\Modelos\Cliente)
│       ├── Produto.php       # Gerencia produtos (App\Modelos\Produto)
│       ├── Carrinho.php      # Gerencia carrinho (App\Modelos\Carrinho)
│       └── Usuario.php       # Gerencia usuários (App\Modelos\Usuario)
│
├── autoload.php              # Configuração do autoload PSR-4
├── index.php                 # Arquivo principal da aplicação
├── exemplo_subnamespace.php  # Exemplo de sub-namespaces
└── README.md                 # Este arquivo
```

## 🎯 Funcionalidades

### Classes Implementadas (com Namespaces Organizados)

#### 1️⃣ **App\Database\Conexao** (`src/Database/Conexao.php`)
- **Namespace**: `App\Database`
- Implementa padrão Singleton
- Gerencia conexão PDO com MySQL
- Trata erros de conexão
- Exibe status da conexão

#### 2️⃣ **App\Modelos\Usuario** (`src/Modelos/Usuario.php`)
- **Namespace**: `App\Modelos`
- Gerencia usuários do sistema (admin, vendedor, gerente)
- Hash de senhas com password_hash
- Controle de status (ativo/inativo)
- Autenticação e alteração de senha

#### 3️⃣ **App\Modelos\Cliente** (`src/Modelos/Cliente.php`)
- **Namespace**: `App\Modelos`
- Armazena dados do cliente (nome, email)
- Mantém histórico de compras
- Calcula total gasto
- Exibe informações formatadas

#### 4️⃣ **App\Modelos\Produto** (`src/Modelos/Produto.php`)
- **Namespace**: `App\Modelos`
- Gerencia dados do produto (nome, preço, categoria)
- Controla estoque
- Realiza vendas com validação de estoque
- Exibe informações formatadas

#### 5️⃣ **App\Modelos\Carrinho** (`src/Modelos/Carrinho.php`)
- **Namespace**: `App\Modelos`
- Associado a um cliente
- Adiciona produtos ao carrinho
- Calcula total da compra
- Finaliza compras e atualiza histórico do cliente

## 🔧 Como Funciona o Autoload PSR-4

### Arquivo `autoload.php` (Padrão PSR-4)

O autoload está configurado seguindo o padrão PSR-4 que mapeia namespaces para diretórios:

```php
// autoload.php
spl_autoload_register(function($classeCompleta) {
    // Mapeamento: App\ → src/
    $prefixoNamespace = 'App\\';
    $diretorioBase = __DIR__ . '/src/';
    
    // Verifica se a classe pertence ao nosso namespace
    $tamanho = strlen($prefixoNamespace);
    if (strncmp($prefixoNamespace, $classeCompleta, $tamanho) !== 0) {
        return; // Não é do nosso namespace
    }
    
    // Remove o prefixo e converte para caminho
    // Exemplo: App\Modelos\Cliente → Modelos/Cliente → src/Modelos/Cliente.php
    $classeRelativa = substr($classeCompleta, $tamanho);
    $arquivo = $diretorioBase . str_replace('\\', '/', $classeRelativa) . '.php';
    
    if (file_exists($arquivo)) {
        require $arquivo;
    }
});
```

### Estrutura das Classes (com Sub-Namespaces)

As classes são organizadas em sub-namespaces que correspondem à estrutura de pastas:

```php
// src/Database/Conexao.php
<?php
namespace App\Database;

class Conexao {
    // ... código da classe
}
```

```php
// src/Modelos/Cliente.php
<?php
namespace App\Modelos;

class Cliente {
    // ... código da classe
}
```

### Arquivo `index.php` (Usando as Classes)

No arquivo principal, incluímos o autoload e importamos as classes:

```php
// index.php
require __DIR__ . '/autoload.php';

// Importando as classes com use (incluindo sub-namespaces)
use App\Database\Conexao;
use App\Modelos\Cliente;
use App\Modelos\Produto;
use App\Modelos\Carrinho;
use App\Modelos\Usuario;

// Agora usamos os nomes curtos
$conexao = Conexao::getInstance();
$usuario = new Usuario("Admin", "admin", "senha123", "admin");
$cliente = new Cliente("Maria", "maria@email.com");
$produto = new Produto("Notebook", 3500, "Informática", 10);
$carrinho = new Carrinho($cliente);
```

### Como Funciona?

1. **Namespaces Hierárquicos**: Classes organizadas em sub-namespaces (`App\Database\`, `App\Modelos\`)
2. **Mapeamento PSR-4**: `App\` é mapeado para o diretório `src/`
3. **Estrutura src/**: Segue o padrão profissional de organização
4. **Arquivo Separado**: Configuração do autoload em `autoload.php`
5. **Inclusão**: O `index.php` inclui o `autoload.php` no início
6. **Import (use)**: Importamos as classes que vamos usar
7. **Registro da Função**: `spl_autoload_register()` registra uma função que será chamada automaticamente
8. **Detecção Automática**: Quando o PHP encontra uma classe não carregada (ex: `new Cliente()`), a função é executada
9. **Conversão**: A função converte `App\Modelos\Cliente` para `src/Modelos/Cliente.php`
10. **Carregamento**: O arquivo é carregado automaticamente com `require`
11. **Transparente**: Todo o processo acontece automaticamente!

## 🚀 Como Usar

### Requisitos
- PHP 7.4 ou superior
- Servidor web (Apache, Nginx) ou PHP embutido

### Executando a Aplicação

#### Opção 1: Servidor Embutido do PHP
```bash
php -S localhost:8000
```

Depois acesse no navegador:
- **Exemplo principal**: `http://localhost:8000/index.php`
- **Exemplo de sub-namespaces**: `http://localhost:8000/exemplo_subnamespace.php`

#### Opção 2: XAMPP/WAMP
1. Coloque o projeto na pasta `htdocs` (XAMPP) ou `www` (WAMP)
2. Acesse:
   - **Exemplo principal**: `http://localhost/3ano2/autoload/index.php`
   - **Exemplo de sub-namespaces**: `http://localhost/3ano2/autoload/exemplo_subnamespace.php`

#### Opção 3: Outro servidor web
Configure o servidor para apontar para a pasta do projeto.

## 💡 Vantagens do Autoload PSR-4 com Namespaces

### ❌ Sem Autoload e Sem Namespaces
```php
// Precisaríamos incluir manualmente cada classe
require 'classes/Cliente.php';
require 'classes/Produto.php';
require 'classes/Carrinho.php';

$cliente = new Cliente("Maria", "maria@email.com");
$produto = new Produto("Notebook", 3500, "Informática", 10);
// Risco de conflito se houver outra classe Cliente em outra biblioteca!
```

### ✅ Com Autoload PSR-4 e Namespaces
```php
// index.php
require __DIR__ . '/autoload.php'; // Um único require!

// Importamos as classes com sub-namespaces
use App\Database\Conexao;
use App\Modelos\Cliente;
use App\Modelos\Produto;
use App\Modelos\Carrinho;

// As classes são carregadas automaticamente quando usadas
$conexao = Conexao::getInstance();
$cliente = new Cliente("Maria", "maria@email.com");
$produto = new Produto("Notebook", 3500, "Informática", 10);
$carrinho = new Carrinho($cliente);
```

### Ou sem importar (usando nomes completos)
```php
require __DIR__ . '/autoload.php';

// Usando nomes completos (Fully Qualified Names)
$conexao = App\Database\Conexao::getInstance();
$cliente = new App\Modelos\Cliente("Maria", "maria@email.com");
$produto = new App\Modelos\Produto("Notebook", 3500, "Informática", 10);
```

### Benefícios:
- ✨ **Menos código**: Não precisa de múltiplos `require`/`include`
- 🎯 **Organização**: Classes carregadas apenas quando necessárias
- 🚀 **Performance**: Carregamento sob demanda (lazy loading)
- 🧹 **Manutenção**: Adicione novas classes sem modificar imports
- 📦 **Escalabilidade**: Funciona com qualquer número de classes
- 🏆 **Namespaces**: Evita conflitos de nomes entre classes
- 🌟 **PSR-4**: Segue padrão reconhecido pela comunidade PHP
- 🔧 **Modular**: Estrutura similar ao Composer

## 🎨 Interface Visual

A aplicação possui uma interface web moderna e responsiva que mostra:
- 📝 Explicação do conceito de autoload PSR-4 com namespaces
- 🔄 Mensagens de debug mostrando quando cada classe é carregada (com namespace completo)
- 📦 Lista de produtos disponíveis
- 👥 Clientes cadastrados
- 🛒 Simulação de compras com carrinho
- 📊 Atualização automática de estoque
- 💰 Resumo financeiro dos clientes
- ✨ Exemplos de código mostrando namespaces e imports

## 📚 Conceitos Demonstrados

1. **PSR-4 Autoloading**: Padrão de autoload da PHP-FIG
2. **Namespaces**: Organização e prevenção de conflitos
3. **spl_autoload_register**: Carregamento automático de classes
4. **Orientação a Objetos**: Uso de classes, encapsulamento e métodos
5. **Type Hinting**: Tipagem forte nos parâmetros e retornos
6. **Composição**: Classes trabalhando juntas (Carrinho usa Cliente e Produto)
7. **Validação**: Controle de estoque antes de vendas
8. **Use Statements**: Importação de classes de namespaces

## 🔍 Para Aprender Mais

### Teste Modificações:
1. Adicione uma nova classe (ex: `Categoria.php`) na pasta `classes/`
2. Adicione o namespace `App` na classe
3. Importe com `use` no `index.php`
4. Veja o autoload PSR-4 funcionar!

### Exemplo de nova classe com namespace:
```php
// classes/Categoria.php
<?php
namespace App;

class Categoria {
    public function __construct(public string $nome) {}
    
    public function getNome(): string {
        return $this->nome;
    }
}
```

```php
// No index.php
use App\Categoria;

$categoria = new Categoria("Eletrônicos");
echo $categoria->getNome();
```

### Estrutura Hierárquica (sub-namespaces):
Você pode criar subpastas e sub-namespaces:

```php
// classes/Models/Usuario.php
<?php
namespace App\Models;

class Usuario {
    // ...
}
```

```php
// No index.php
use App\Models\Usuario;

$usuario = new Usuario();
// O autoload PSR-4 carregará automaticamente de classes/Models/Usuario.php
```

## 🎓 Padrões de Autoload

### ✅ Este Projeto Usa: PSR-4

Este exemplo implementa o padrão **PSR-4** (PHP Standards Recommendation) com namespaces, que é o padrão moderno e recomendado pela comunidade PHP.

### Comparação de Padrões:

#### PSR-4 (Usado neste projeto) ✅
- Mapeia namespaces para diretórios
- Mais flexível e moderno
- Usado pelo Composer
- Exemplo: `App\Models\Usuario` → `classes/Models/Usuario.php`

#### PSR-0 (Descontinuado) ❌
- Padrão antigo
- Menos flexível
- Não recomendado para novos projetos

### Para Projetos Reais:

Em produção, use o **Composer** que implementa PSR-4 automaticamente:

```json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
```

Depois execute:
```bash
composer dump-autoload
```

E no código:
```php
require __DIR__ . '/vendor/autoload.php';
```

## 📝 Notas

- Este é um projeto **educacional** para fins de demonstração
- Implementa **PSR-4** manualmente para aprendizado
- Em produção, use o autoload do **Composer** que já implementa PSR-4
- As classes usam PHP 8.0+ (promoted properties no construtor)
- Demonstra conceitos fundamentais de namespaces e autoload moderno

## 🆚 Diferença: Autoload Manual vs Composer

### Este Projeto (Educacional)
```php
// autoload.php - implementação manual PSR-4
spl_autoload_register(function($classe) { /* ... */ });
```

### Projetos Reais (Composer)
```bash
composer install
```
```php
require 'vendor/autoload.php'; // Pronto!
```

Ambos usam PSR-4, mas o Composer automatiza e adiciona mais funcionalidades.

## 👨‍💻 Autor

Projeto criado para fins educacionais - Demonstração de Autoload em PHP

## 📄 Licença

Este projeto é livre para uso educacional e modificação.

---

**Divirta-se aprendendo! 🎉**

