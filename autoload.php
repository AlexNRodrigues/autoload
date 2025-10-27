<?php
/**
 * ============================================
 * AUTOLOAD PSR-4 - Sistema de carregamento automático de classes
 * ============================================
 * 
 * Este arquivo configura o autoload usando spl_autoload_register
 * seguindo o padrão PSR-4 (PHP Standards Recommendation).
 * 
 * A função registrada será chamada automaticamente sempre que
 * tentarmos usar uma classe que ainda não foi carregada.
 * 
 * Mapeamento de Namespaces:
 * - Namespace "App\" é mapeado para a pasta "src/"
 * - Exemplo: App\Modelos\Cliente → src/Modelos/Cliente.php
 * - Exemplo: App\Database\Conexao → src/Database/Conexao.php
 * 
 * Convenções PSR-4:
 * - O nome do arquivo deve ser igual ao nome da classe
 * - Namespaces devem corresponder à estrutura de diretórios
 * - Use barra invertida (\) para separar namespaces
 */

spl_autoload_register(function($classeCompleta) {
    // Prefixo do namespace base do projeto
    $prefixoNamespace = 'App\\';
    
    // Diretório base para o namespace
    $diretorioBase = __DIR__ . '/src/';
    
    // 1. Verifica se a classe usa o namespace do nosso projeto
    // strncmp compara os primeiros N caracteres
    $tamanho = strlen($prefixoNamespace);
    if (strncmp($prefixoNamespace, $classeCompleta, $tamanho) !== 0) {
        // Não é do nosso namespace, este autoloader não faz nada
        return;
    }
    
    // 2. Obtém o nome relativo da classe (remove o prefixo do namespace)
    // Exemplo: "App\Cliente" vira "Cliente"
    // Exemplo: "App\Models\Usuario" vira "Models\Usuario"
    $classeRelativa = substr($classeCompleta, $tamanho);
    
    // 3. Converte o namespace em caminho de arquivo
    // Troca '\' por '/' e adiciona .php
    // Exemplo: "Models\Usuario" vira "Models/Usuario.php"
    $arquivo = $diretorioBase . str_replace('\\', '/', $classeRelativa) . '.php';
    
    // 4. Se o arquivo existir, carrega-o
    if (file_exists($arquivo)) {
        require $arquivo;
        
        // Mensagem de debug (opcional - comente se não quiser ver)
        echo "<div class='info-box'>";
        echo "<strong>🔄 Autoload PSR-4:</strong> ";
        echo "Classe <span class='highlight'>{$classeCompleta}</span> ";
        echo "carregada de <code>" . str_replace(__DIR__ . '/', '', $arquivo) . "</code>";
        echo "</div>";
    } else {
        // Mensagem de erro caso a classe não seja encontrada
        echo "<div style='background-color: #f8d7da; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<strong>⚠️ Erro:</strong> Não foi possível carregar a classe <code>{$classeCompleta}</code>. ";
        echo "Arquivo esperado: <code>" . str_replace(__DIR__ . '/', '', $arquivo) . "</code>";
        echo "</div>";
    }
});

