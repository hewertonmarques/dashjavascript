<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Postagens</title>
    <link rel="stylesheet" href="tabelas.css">
    <link rel="stylesheet" href="dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos básicos para o Modal de Cadastro/Edição */
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0; top: 0; width: 100%; height: 100%; 
            background-color: rgba(0,0,0,0.5);
            justify-content: center; align-items: center;
        }
        .modal-content {
            background-color: #fff; padding: 20px; border-radius: 8px; width: 400px; max-width: 90%;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .modal-header h3 { margin: 0; }
        .close-btn { cursor: pointer; font-size: 20px; background: none; border: none; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #28a745; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; width: 100%; }
        .btn-submit:hover { background-color: #218838; }
        .btn-delete { background-color: #dc3545; color: white; border: none; padding: 5px 8px; border-radius: 4px; cursor: pointer; margin-left: 5px;}
        .btn-delete:hover { background-color: #c82333; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'menu.php'; ?>
        <main>
            <div class="header-content">
                <div class="header title">
                    <h2>Gestão de Postagens</h2>
                    <p>Visualize e gerencie as postagens do sistema.</p>
                </div>
                <!-- Alterado de link para botão para abrir o Modal -->
                <button class="btn-add" id="btnAbrirModal"><i class="fa-solid fa-plus"></i> Adicionar Postagem</button>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Conteúdo</th>
                            <th>Categoria</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="tabelaPostagens">
                        <!-- Os dados do LocalStorage serão renderizados aqui via JavaScript -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" style="text-align: right;" id="totalRegistros">Total: 0 registros...</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </main>
    </div>
    <?php include 'rodape.php'; ?>

    <!-- MODAL DE CADASTRO / EDIÇÃO -->
    <div id="modalPostagem" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Nova Postagem</h3>
                <button class="close-btn" id="btnFecharModal">&times;</button>
            </div>
            <form id="formPostagem">
                <input type="hidden" id="postId"> <!-- Campo oculto para controlar Edição -->
                
                <div class="form-group">
                    <label for="postTitulo">Título</label>
                    <input type="text" id="postTitulo" required>
                </div>
                <div class="form-group">
                    <label for="postConteudo">Conteúdo</label>
                    <textarea id="postConteudo" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="postCategoria">Categoria</label>
                    <select id="postCategoria" required>
                        <option value="Alto">Alto</option>
                        <option value="Medio">Médio</option>
                        <option value="Baixo">Baixo</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="postStatus">Status</label>
                    <select id="postStatus" required>
                        <option value="Ativo">Ativo</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>
                <button type="submit" class="btn-submit" id="btnSalvar">Salvar</button>
            </form>
        </div>
    </div>

    <!-- LOGICA DO CRUD COM LOCALSTORAGE -->
    <script>
        // Seletores de elementos do DOM
        const tabelaPostagens = document.getElementById('tabelaPostagens');
        const totalRegistros = document.getElementById('totalRegistros');
        const modal = document.getElementById('modalPostagem');
        const formPostagem = document.getElementById('formPostagem');
        
        const btnAbrirModal = document.getElementById('btnAbrirModal');
        const btnFecharModal = document.getElementById('btnFecharModal');
        const modalTitle = document.getElementById('modalTitle');
        
        // Campos do Formulário
        const postId = document.getElementById('postId');
        const postTitulo = document.getElementById('postTitulo');
        const postConteudo = document.getElementById('postConteudo');
        const postCategoria = document.getElementById('postCategoria');
        const postStatus = document.getElementById('postStatus');

        // Carga inicial de dados mockados se o LocalStorage estiver vazio
        const dadosIniciais = [
            { id: 1, titulo: 'Sites', conteudo: 'Importantes', categoria: 'Alto', status: 'Ativo' },
            { id: 2, titulo: 'Documentos', conteudo: 'Manuais da equipe', categoria: 'Medio', status: 'Ativo' },
            { id: 3, titulo: 'Links', conteudo: 'Ferramentas internas', categoria: 'Baixo', status: 'Inativo' }
        ];

        // Função para buscar dados do LocalStorage
        function obterPostagens() {
            const lista = localStorage.getItem('postagens');
            if (!lista) {
                localStorage.setItem('postagens', JSON.stringify(dadosIniciais));
                return dadosIniciais;
            }
            return JSON.parse(lista);
        }

        // Função para salvar dados no LocalStorage
        function salvarPostagens(lista) {
            localStorage.setItem('postagens', JSON.stringify(lista));
            renderizarTabela();
        }

        // R - READ (Ler/Listar dados na tabela)
        function renderizarTabela() {
            const postagens = obterPostagens();
            tabelaPostagens.innerHTML = '';

            if (postagens.length === 0) {
                tabelaPostagens.innerHTML = `<tr><td colspan="6" style="text-align:center;">Nenhuma postagem encontrada.</td></tr>`;
                totalRegistros.textContent = 'Total: 0 registros';
                return;
            }

            postagens.forEach(post => {
                const badgeClass = post.status.toLowerCase() === 'ativo' ? 'ativo' : 'inativo';
                const tr = document.createElement('tr');
                
                tr.innerHTML = `
                    <td>${String(post.id).padStart(2, '0')}</td>
                    <td>${post.titulo}</td>
                    <td>${post.conteudo}</td>
                    <td>${post.categoria}</td>
                    <td><span class="badge ${badgeClass}">${post.status}</span></td>
                    <td>
                        <button class="btn-icon" onclick="editarPostagem(${post.id})" title="Editar"><i class="fa-solid fa-pen"></i></button>
                        <button class="btn-delete" onclick="deletarPostagem(${post.id})" title="Excluir"><i class="fa-solid fa-trash"></i></button>
                    </td>
                `;
                tabelaPostagens.appendChild(tr);
            });

            totalRegistros.textContent = `Total: ${postagens.length} registro(s) encontrado(s).`;
        }

        // C e U - CREATE e UPDATE (Salvar Novo ou Atualizar existente)
        formPostagem.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const lista = obterPostagens();
            const idAtual = postId.value;

            if (idAtual) {
                // UPDATE: Encontra o item existente e altera
                const index = lista.findIndex(p => p.id == idAtual);
                if (index !== -1) {
                    lista[index].titulo = postTitulo.value;
                    lista[index].conteudo = postConteudo.value;
                    lista[index].categoria = postCategoria.value;
                    lista[index].status = postStatus.value;
                }
            } else {
                // CREATE: Gera novo ID incremental e adiciona à lista
                const novoId = lista.length > 0 ? Math.max(...lista.map(p => p.id)) + 1 : 1;
                const novaPostagem = {
                    id: novoId,
                    titulo: postTitulo.value,
                    conteudo: postConteudo.value,
                    categoria: postCategoria.value,
                    status: postStatus.value
                };
                lista.push(novaPostagem);
            }

            salvarPostagens(lista);
            fecharModal();
        });

        // Carregar dados no formulário para Edição
        window.editarPostagem = function(id) {
            const lista = obterPostagens();
            const post = lista.find(p => p.id == id);

            if (post) {
                modalTitle.textContent = "Editar Postagem";
                postId.value = post.id;
                postTitulo.value = post.titulo;
                postConteudo.value = post.conteudo;
                postCategoria.value = post.categoria;
                postStatus.value = post.status;
                
                modal.style.display = 'flex';
            }
        }

        // D - DELETE (Apagar registro)
        window.deletarPostagem = function(id) {
            if (confirm("Tem certeza que deseja excluir esta postagem?")) {
                let lista = obterPostagens();
                lista = lista.filter(p => p.id != id);
                salvarPostagens(lista);
            }
        }

        // Controle do Modal
        btnAbrirModal.onclick = function() {
            modalTitle.textContent = "Nova Postagem";
            formPostagem.reset();
            postId.value = ''; // Garante que o ID está vazio (indica Novo Registro)
            modal.style.display = 'flex';
        }

        function fecharModal() {
            modal.style.display = 'none';
        }

        btnFecharModal.onclick = fecharModal;
        
        // Fechar se clicar fora da caixa branca do modal
        window.onclick = function(event) {
            if (event.target == modal) {
                fecharModal();
            }
        }

        // Executa ao carregar a página
        document.addEventListener('DOMContentLoaded', renderizarTabela);
    </script>
</body>
</html>