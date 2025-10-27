<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo de Autoload com spl_autoload_register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        h1 {
            color: #667eea;
            text-align: center;
            margin-bottom: 10px;
            font-size: 2.5em;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-style: italic;
        }

        .section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #667eea;
        }

        .section h2 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 1.5em;
        }

        .produto-item,
        .cliente-item {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
        }

        .highlight {
            background-color: #fff3cd;
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
        }

        .success {
            color: #28a745;
            font-weight: bold;
        }

        .info-box {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #2196F3;
            margin: 15px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>🚀 Demonstração de Autoload</h1>
        <p class="subtitle">Exemplo prático usando spl_autoload_register</p>

        <div class="info-box">
            <strong>💡 O que é Autoload?</strong>
            <p>O autoload permite carregar automaticamente as classes PHP quando elas são utilizadas, sem precisar usar <code>require</code> ou <code>include</code> manualmente.</p>
        </div>

        <div class="section">
            <h2>📝 Código do Autoload PSR-4</h2>
            <p>Veja como configuramos o autoload seguindo o padrão <strong>PSR-4</strong> no arquivo <code>autoload.php</code>:</p>
            <div class="code-block">
                // Mapeamento: App\ → src/<br>
                spl_autoload_register(function($classeCompleta) {<br>
                &nbsp;&nbsp;&nbsp;&nbsp;$prefixoNamespace = 'App\\';<br>
                &nbsp;&nbsp;&nbsp;&nbsp;$diretorioBase = __DIR__ . '/src/';<br>
                &nbsp;&nbsp;&nbsp;&nbsp;<br>
                &nbsp;&nbsp;&nbsp;&nbsp;// Remove o prefixo e converte para caminho<br>
                &nbsp;&nbsp;&nbsp;&nbsp;$classeRelativa = substr($classeCompleta, strlen($prefixoNamespace));<br>
                &nbsp;&nbsp;&nbsp;&nbsp;$arquivo = $diretorioBase . str_replace('\\\\', '/', $classeRelativa) . '.php';<br>
                &nbsp;&nbsp;&nbsp;&nbsp;<br>
                &nbsp;&nbsp;&nbsp;&nbsp;if (file_exists($arquivo)) require $arquivo;<br>
                });
            </div>
            <p>✅ No <code>index.php</code>, incluímos o autoload e importamos as classes:</p>
            <div class="code-block">
                require __DIR__ . '/autoload.php';<br>
                <br>
                use App\Modelos\Cliente;<br>
                use App\Modelos\Produto;<br>
                use App\Modelos\Carrinho;<br>
                use App\Database\Conexao;
            </div>
            <p>Com isso, as classes organizadas na pasta <span class="highlight">src/</span> são carregadas automaticamente!</p>
        </div>

        <?php
        // ============================================
        // INCLUINDO O AUTOLOAD
        // ============================================
        // Carrega o arquivo que configura o autoload PSR-4
        require __DIR__ . '/autoload.php';

        // ============================================
        // IMPORTANDO AS CLASSES (use statements)
        // ============================================
        // Com namespaces, importamos as classes que vamos usar
        // Isso permite usar os nomes curtos
        use App\Modelos\Cliente;
        use App\Modelos\Produto;
        use App\Modelos\Carrinho;
        use App\Modelos\Usuario;
        use App\Database\Conexao;

        echo "<div class='section'>";
        echo "<h2>🏗️ Arquitetura do Projeto</h2>";
        echo "<p>✨ Projeto organizado seguindo a estrutura <code>/src/</code>:</p>";
        echo "<div class='code-block'>";
        echo "/projeto/<br>";
        echo "|<br>";
        echo "|-- /src/<br>";
        echo "|&nbsp;&nbsp;&nbsp;|-- Database/<br>";
        echo "|&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;`-- Conexao.php<br>";
        echo "|&nbsp;&nbsp;&nbsp;`-- Modelos/<br>";
        echo "|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|-- Cliente.php<br>";
        echo "|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|-- Produto.php<br>";
        echo "|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|-- Carrinho.php<br>";
        echo "|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;`-- Usuario.php<br>";
        echo "|<br>";
        echo "|-- autoload.php<br>";
        echo "`-- index.php<br>";
        echo "</div>";
        echo "<p><strong>💡 Importações:</strong></p>";
        echo "<ul style='margin-left: 20px;'>";
        echo "<li><code>use App\\Modelos\\Cliente;</code></li>";
        echo "<li><code>use App\\Modelos\\Produto;</code></li>";
        echo "<li><code>use App\\Modelos\\Carrinho;</code></li>";
        echo "<li><code>use App\\Modelos\\Usuario;</code></li>";
        echo "<li><code>use App\\Database\\Conexao;</code></li>";
        echo "</ul>";
        echo "</div>";

        // ============================================
        // TESTANDO CONEXÃO COM BANCO
        // ============================================
        echo "<div class='section'>";
        echo "<h2>🔌 Conexão com Banco de Dados</h2>";
        $conexao = Conexao::getInstance();
        echo "<p>" . $conexao->getStatus() . "</p>";
        echo "<p style='color: #666; margin-top: 10px;'><em>Classe: <code>App\\Database\\Conexao</code></em></p>";
        echo "</div>";

        // ============================================
        // USUÁRIOS DO SISTEMA
        // ============================================
        echo "<div class='section'>";
        echo "<h2>👤 Usuários do Sistema</h2>";

        $admin = new Usuario("Administrador", "admin", "admin123", "admin");
        $vendedor = new Usuario("Carlos Vendedor", "carlos", "senha123", "vendedor");

        echo "<div style='background: white; padding: 15px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>";
        echo $admin->exibirInfo();
        echo "</div>";

        echo "<div style='background: white; padding: 15px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>";
        echo $vendedor->exibirInfo();
        echo "</div>";

        echo "<p style='color: #666; margin-top: 10px;'><em>Classe: <code>App\\Modelos\\Usuario</code></em></p>";
        echo "</div>";

        // ============================================
        // CRIANDO PRODUTOS
        // ============================================
        echo "<div class='section'>";
        echo "<h2>📦 Produtos Disponíveis</h2>";

        // Ao instanciar Produto, o autoload carrega automaticamente classes/Produto.php
        $produto1 = new Produto("Notebook Dell", 3500.00, "Informática", 10);
        $produto2 = new Produto("Mouse Gamer", 150.00, "Periféricos", 25);
        $produto3 = new Produto("Teclado Mecânico", 450.00, "Periféricos", 15);
        $produto4 = new Produto("Monitor 27\"", 1200.00, "Informática", 8);

        $produtos = [$produto1, $produto2, $produto3, $produto4];

        foreach ($produtos as $produto) {
            echo "<div class='produto-item'>{$produto->exibirInfo()}</div>";
        }

        echo "</div>";

        // ============================================
        // CRIANDO CLIENTES
        // ============================================
        echo "<div class='section'>";
        echo "<h2>👥 Clientes Cadastrados</h2>";

        // Ao instanciar Cliente, o autoload carrega automaticamente classes/Cliente.php
        $cliente1 = new Cliente("Maria Silva", "maria@email.com");
        $cliente2 = new Cliente("João Santos", "joao@email.com");

        echo "<div class='cliente-item'>{$cliente1->exibirInfo()}</div>";
        echo "<div class='cliente-item'>{$cliente2->exibirInfo()}</div>";

        echo "</div>";

        // ============================================
        // SIMULANDO COMPRAS
        // ============================================
        echo "<div class='section'>";
        echo "<h2>🛒 Realizando Compras</h2>";

        // Ao instanciar Carrinho, o autoload carrega automaticamente classes/Carrinho.php
        $carrinho1 = new Carrinho($cliente1);
        $carrinho1->adicionarItem($produto1);
        $carrinho1->adicionarItem($produto2);

        echo "<p><strong>Maria</strong> adicionou ao carrinho:</p>";
        foreach ($carrinho1->getItens() as $item) {
            echo "<div class='produto-item'>✓ {$item->getNome()} - R$ " . number_format($item->getPreco(), 2, ',', '.') . "</div>";
        }
        echo $carrinho1->finalizarCompra();

        $carrinho2 = new Carrinho($cliente2);
        $carrinho2->adicionarItem($produto3);
        $carrinho2->adicionarItem($produto4);

        echo "<p style='margin-top: 20px;'><strong>João</strong> adicionou ao carrinho:</p>";
        foreach ($carrinho2->getItens() as $item) {
            echo "<div class='produto-item'>✓ {$item->getNome()} - R$ " . number_format($item->getPreco(), 2, ',', '.') . "</div>";
        }
        echo $carrinho2->finalizarCompra();

        echo "</div>";

        // ============================================
        // ESTOQUE ATUALIZADO
        // ============================================
        echo "<div class='section'>";
        echo "<h2>📊 Estoque Atualizado (após as vendas)</h2>";

        foreach ($produtos as $produto) {
            echo "<div class='produto-item'>{$produto->exibirInfo()}</div>";
        }

        echo "</div>";

        // ============================================
        // RESUMO DOS CLIENTES
        // ============================================
        echo "<div class='section'>";
        echo "<h2>💰 Resumo Final dos Clientes</h2>";
        echo "<div class='cliente-item'>{$cliente1->exibirInfo()}</div>";
        echo "<div class='cliente-item'>{$cliente2->exibirInfo()}</div>";
        echo "</div>";

        echo "<div class='section' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;'>";
        echo "<h2 style='color: white;'>✨ Conclusão</h2>";
        echo "<p>A aplicação demonstrou o uso de <strong>spl_autoload_register com PSR-4</strong> e <strong>namespaces</strong> organizados em <code>/src/</code>:</p>";
        echo "<p style='margin-top: 15px;'><strong>📂 Estrutura de Classes:</strong></p>";
        echo "<ul style='margin-left: 20px; margin-top: 10px;'>";
        echo "<li><strong>App\\Database\\Conexao</strong> - Gerencia conexão com BD</li>";
        echo "<li><strong>App\\Modelos\\Usuario</strong> - Gerencia usuários do sistema</li>";
        echo "<li><strong>App\\Modelos\\Cliente</strong> - Gerencia dados dos clientes</li>";
        echo "<li><strong>App\\Modelos\\Produto</strong> - Gerencia produtos e estoque</li>";
        echo "<li><strong>App\\Modelos\\Carrinho</strong> - Gerencia o carrinho de compras</li>";
        echo "</ul>";
        echo "<p style='margin-top: 15px;'><strong>🎯 Padrões Utilizados:</strong></p>";
        echo "<ul style='margin-left: 20px;'>";
        echo "<li>✅ <strong>PSR-4</strong>: Padrão de autoload reconhecido pela comunidade PHP</li>";
        echo "<li>✅ <strong>Namespaces Hierárquicos</strong>: Database/ e Modelos/</li>";
        echo "<li>✅ <strong>Pasta src/</strong>: Padrão usado em projetos profissionais</li>";
        echo "<li>✅ <strong>Autoload</strong>: Carregamento automático sem require/include manual</li>";
        echo "</ul>";
        echo "<p style='margin-top: 15px;'><strong>Vantagens:</strong> Código profissional, organizado e escalável seguindo boas práticas! 🎉</p>";
        echo "</div>";

        echo "<div class='section'>";
        echo "<h2>🔗 Mais Exemplos</h2>";
        echo "<p>📂 <a href='exemplo_subnamespace.php' style='color: #667eea; text-decoration: none; font-weight: bold;'>Ver exemplo de Sub-Namespaces (App\\Models\\Categoria) →</a></p>";
        echo "<p style='margin-top: 10px; color: #666;'>Aprenda como organizar classes em estruturas hierárquicas usando sub-namespaces!</p>";
        echo "</div>";
        ?>

    </div>
</body>

</html>