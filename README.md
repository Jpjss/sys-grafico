# Dashboard de Vendas - Chart.js com PHP

Sistema de dashboard em tempo real usando Chart.js, JavaScript e PHP com AJAX para atualização automática.

## 📁 Estrutura do Projeto

```
sys-grafico/
├── index.html      # Página principal do dashboard
├── styles.css      # Estilos CSS
├── script.js       # Lógica JavaScript com AJAX
├── config.php      # Configuração do banco de dados
├── api.php         # API PHP que retorna dados JSON
└── README.md       # Este arquivo
```

## 🚀 Como Usar

### 1. Configurar o Banco de Dados

Edite o arquivo `config.php` e configure suas credenciais:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'seu_banco');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
```

### 2. Ajustar a Query SQL

No arquivo `api.php`, ajuste a query SQL conforme sua estrutura de banco:

```php
$sql = "SELECT 
            produto,
            SUM(valor_venda) as total_vendas
        FROM vendas
        GROUP BY produto
        ORDER BY total_vendas $ordem
        LIMIT :limite";
```

**Importante:** Certifique-se de que sua tabela tenha os campos `produto` e `valor_venda`.

### 3. Executar o Projeto

#### Opção 1: Servidor PHP Embutido
```bash
php -S localhost:8000
```

#### Opção 2: XAMPP/WAMP/MAMP
- Coloque os arquivos na pasta `htdocs` (XAMPP) ou equivalente
- Acesse: `http://localhost/sys-grafico`

### 4. Acessar o Dashboard

Abra seu navegador em:
```
http://localhost:8000
```

## ⚙️ Funcionalidades

- ✅ **Atualização Automática via AJAX** - Sem recarregar a página
- ✅ **Gráfico de Barras Horizontal** - Animado com Chart.js
- ✅ **Controles Dinâmicos**:
  - Limite de produtos (5, 10, 15, 20)
  - Intervalo de atualização (2s, 5s, 10s, 30s)
  - Ordenação (crescente/decrescente)
- ✅ **Pausar/Retomar** atualização automática
- ✅ **Design Responsivo** - Funciona em mobile e desktop
- ✅ **Cores Automáticas** - Paleta de 10 cores para os produtos

## 📊 Estrutura do Banco de Dados

Exemplo de estrutura da tabela `vendas`:

```sql
CREATE TABLE vendas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto VARCHAR(255) NOT NULL,
    valor_venda DECIMAL(10, 2) NOT NULL,
    data_venda DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Dados de exemplo
INSERT INTO vendas (produto, valor_venda) VALUES
('Produto A', 1500.00),
('Produto B', 2300.00),
('Produto C', 890.00);
```

## 🔧 Tecnologias Utilizadas

- **HTML5** - Estrutura da página
- **CSS3** - Estilização moderna com gradientes
- **JavaScript (ES6+)** - Lógica do cliente e AJAX
- **Chart.js 4.4.0** - Biblioteca de gráficos
- **PHP 7.4+** - Backend e API
- **MySQL/MariaDB** - Banco de dados

## 🎨 Personalização

### Cores do Gráfico
Edite a paleta de cores no arquivo `api.php`:

```php
$paletaCores = [
    'rgba(59, 130, 246, 0.8)',   // Azul
    'rgba(16, 185, 129, 0.8)',   // Verde
    // Adicione mais cores aqui
];
```

### Intervalo de Atualização
Adicione mais opções no `index.html`:

```html
<option value="60000">1 minuto</option>
```

## 🐛 Troubleshooting

### Erro: "Failed to fetch"
- Verifique se o servidor PHP está rodando
- Confirme que o arquivo `api.php` está acessível

### Erro: "Connection refused"
- Verifique as credenciais do banco em `config.php`
- Certifique-se de que o MySQL está rodando

### Gráfico não aparece
- Abra o Console do navegador (F12) para ver erros
- Verifique se há dados no banco de dados

## 📝 Licença

Este projeto é livre para uso pessoal e comercial.

## 🤝 Contribuições

Sinta-se livre para melhorar este projeto!
