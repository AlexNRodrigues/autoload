<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo de Sub-Namespace</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #667eea;
            text-align: center;
            margin-bottom: 10px;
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
        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
        }
        .info-box {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #2196F3;
            margin: 15px 0;
        }
        .success-box {
            background: #d4edda;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
            margin: 15px 0;
        }
        .highlight {
            background-color: #fff3cd;
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🌳 Sub-Namespaces com PSR-4</h1>
        <p class="subtitle">Demonstração de estrutura hierárquica de namespaces</p>

        <div class="info-box">
            <strong>💡 O que são Sub-Namespaces?</strong>
            <p>Sub-namespaces permitem organizar classes em uma estrutura hierárquica, similar a pastas dentro de pastas. O padrão PSR-4 mapeia automaticamente essa estrutura para o sistema de arquivos.</p>
        </div>

        <div class="section">
            <h2>📁 Estrutura de Diretórios</h2>
            <div class="code-block">
src/<br>
├── Database/<br>
│&nbsp;&nbsp;&nbsp;└── Conexao.php    → namespace App\Database;<br>
└── Modelos/<br>
&nbsp;&nbsp;&nbsp;&nbsp;├── Cliente.php    → namespace App\Modelos;<br>
&nbsp;&nbsp;&nbsp;&nbsp;├── Produto.php    → namespace App\Modelos;<br>
&nbsp;&nbsp;&nbsp;&nbsp;├── Carrinho.php   → namespace App\Modelos;<br>
&nbsp;&nbsp;&nbsp;&nbsp;└── Usuario.php    → namespace App\Modelos;
            </div>
        </div>

        <div class="section">
            <h2>🔧 Como Funciona?</h2>
            <p><strong>Mapeamento PSR-4:</strong></p>
            <ul style="margin-left: 20px;">
                <li><code>App\</code> → <code>src/</code></li>
                <li><code>App\Database\</code> → <code>src/Database/</code></li>
                <li><code>App\Modelos\</code> → <code>src/Modelos/</code></li>
                <li><code>App\Modelos\Cliente</code> → <code>src/Modelos/Cliente.php</code></li>
            </ul>
        </div>

<?php
// Inclui o autoload PSR-4
require __DIR__ . '/autoload.php';

// Importando classes com sub-namespace
use App\Modelos\Cliente;
use App\Modelos\Usuario;
use App\Database\Conexao;

echo "<div class='section'>";
echo "<h2>📝 Código de Importação</h2>";
echo "<div class='code-block'>";
echo "// Importando as classes com sub-namespaces<br>";
echo "use App\\Modelos\\Cliente;<br>";
echo "use App\\Modelos\\Usuario;<br>";
echo "use App\\Database\\Conexao;<br>";
echo "<br>";
echo "// Criando instâncias<br>";
echo "\$cliente = new Cliente('Ana Silva', 'ana@email.com');<br>";
echo "\$usuario = new Usuario('Admin', 'admin', 'senha123', 'admin');<br>";
echo "\$conexao = Conexao::getInstance();<br>";
echo "</div>";
echo "</div>";

// Testando Database
echo "<div class='section'>";
echo "<h2>🔌 Namespace: App\\Database</h2>";
$conexao = Conexao::getInstance();
echo "<div class='success-box'>";
echo "<p>" . $conexao->getStatus() . "</p>";
echo "</div>";
echo "<p><code>src/Database/Conexao.php</code></p>";
echo "</div>";

// Testando Modelos - Usuario
echo "<div class='section'>";
echo "<h2>👤 Namespace: App\\Modelos\\Usuario</h2>";
$admin = new Usuario('Administrador', 'admin', 'senha123', 'admin');
$gerente = new Usuario('Maria Gerente', 'maria', 'senha456', 'gerente');

echo "<div class='success-box'>";
echo "<p>✅ " . $admin->exibirInfo() . "</p>";
echo "<p>✅ " . $gerente->exibirInfo() . "</p>";
echo "</div>";
echo "<p><code>src/Modelos/Usuario.php</code></p>";
echo "</div>";

// Testando Modelos - Cliente
echo "<div class='section'>";
echo "<h2>👥 Namespace: App\\Modelos\\Cliente</h2>";
$cliente1 = new Cliente('Ana Silva', 'ana@email.com');
$cliente2 = new Cliente('Pedro Santos', 'pedro@email.com');

echo "<div class='success-box'>";
echo "<p>✅ " . $cliente1->exibirInfo() . "</p>";
echo "<p>✅ " . $cliente2->exibirInfo() . "</p>";
echo "</div>";
echo "<p><code>src/Modelos/Cliente.php</code></p>";
echo "</div>";

echo "<div class='info-box'>";
echo "<strong>🎯 Observe:</strong>";
echo "<ul style='margin-left: 20px; margin-top: 10px;'>";
echo "<li>As classes <span class='highlight'>App\\Database\\*</span> e <span class='highlight'>App\\Modelos\\*</span> foram carregadas automaticamente</li>";
echo "<li>Os arquivos estão organizados em <span class='highlight'>src/Database/</span> e <span class='highlight'>src/Modelos/</span></li>";
echo "<li>O autoload PSR-4 mapeou os namespaces para a estrutura de pastas</li>";
echo "<li>Não foi necessário nenhum <code>require</code> manual!</li>";
echo "</ul>";
echo "</div>";

echo "<div class='section' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;'>";
echo "<h2 style='color: white;'>✨ Vantagens dos Sub-Namespaces</h2>";
echo "<ul style='margin-left: 20px;'>";
echo "<li>📁 <strong>Organização</strong>: Estrutura lógica e hierárquica</li>";
echo "<li>🎯 <strong>Modularidade</strong>: Agrupa classes relacionadas</li>";
echo "<li>🚫 <strong>Evita Conflitos</strong>: Namespaces únicos para cada classe</li>";
echo "<li>📦 <strong>Escalável</strong>: Fácil adicionar novos níveis</li>";
echo "<li>🏢 <strong>Padrão Profissional</strong>: Usado em frameworks modernos</li>";
echo "</ul>";
echo "<p style='margin-top: 15px;'><strong>Estrutura do nosso projeto:</strong></p>";
echo "<ul style='margin-left: 20px;'>";
echo "<li><code>App\\Database\\Conexao</code> → <code>src/Database/Conexao.php</code></li>";
echo "<li><code>App\\Modelos\\Usuario</code> → <code>src/Modelos/Usuario.php</code></li>";
echo "<li><code>App\\Modelos\\Cliente</code> → <code>src/Modelos/Cliente.php</code></li>";
echo "</ul>";
echo "<p style='margin-top: 15px;'><strong>Exemplos de expansão futura:</strong></p>";
echo "<ul style='margin-left: 20px;'>";
echo "<li><code>App\\Controllers\\</code> → <code>src/Controllers/</code></li>";
echo "<li><code>App\\Services\\</code> → <code>src/Services/</code></li>";
echo "<li><code>App\\Helpers\\</code> → <code>src/Helpers/</code></li>";
echo "</ul>";
echo "</div>";
?>

        <div class="section">
            <h2>🔗 Links Úteis</h2>
            <p><a href="index.php" style="color: #667eea; text-decoration: none; font-weight: bold;">← Voltar para o exemplo principal</a></p>
        </div>
    </div>
</body>
</html>

