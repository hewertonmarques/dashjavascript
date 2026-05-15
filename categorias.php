<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Categorias</title>
    <link rel="stylesheet" href="tabelas.css">
    <link rel="stylesheet" href="dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos simples para o Modal de cadastro/edição */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: #fff; margin: 15% auto; padding: 20px; width: 300px; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input, .form-group select { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn-form { padding: 8px 12px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'menu.php'; ?>
        
        <main>
            <div class="header-content">
                <div class="header-title">
                    <h2>Gestão de Categorias</h2>
                    <p>Visualize as Categorias.</p>
                </div>
                <!-- Mudamos o link para um botão que abre o modal -->
                <button id="btn-nova-categoria" class="btn-add"><i class="fa-solid fa-plus"></i> Adicionar Categoria</button>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="lista-categorias">
                        <!-- Os dados do LocalStorage entrarão aqui via JS -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" align="right" id="total-registros">Total de registros: 0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </main>
    </div>

    <!-- MODAL DE CADASTRO / EDIÇÃO -->
    <div id="modal-categoria" class="modal">
        <div class="modal-content">
            <h3 id="modal-titulo">Nova Categoria</h3>
            <input type="hidden" id="categoria-id">
            <div class="form-group">
                <label for="categoria-nome">Nome:</label>
                <input type="text" id="categoria-nome" required>
            </div>
            <div class="form-group">
                <label for="categoria-status">Status:</label>
                <select id="categoria-status">
                    <option value="Ativo">Ativo</option>
                    <option value="Inativo">Inativo</option>
                </select>
            </div>
            <button class="btn-form" id="btn-salvar">Salvar</button>
            <button class="btn-form" id="btn-fechar" style="background:#ccc;">Cancelar</button>
        </div>
    </div>

    <?php include 'rodape.php'; ?>

    <!-- Importa o script do CRUD -->
    <script src="crud-categorias.js"></script>
</body>
</html>