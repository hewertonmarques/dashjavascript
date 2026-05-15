// Elementos do DOM
const tbody = document.getElementById('lista-categorias');
const totalRegistros = document.getElementById('total-registros');
const modal = document.getElementById('modal-categoria');
const modalTitulo = document.getElementById('modal-titulo');
const inputId = document.getElementById('categoria-id');
const inputNome = document.getElementById('categoria-nome');
const selectStatus = document.getElementById('categoria-status');

const btnNovaCategoria = document.getElementById('btn-nova-categoria');
const btnFechar = document.getElementById('btn-fechar');
const btnSalvar = document.getElementById('btn-salvar');

// Chave utilizada no LocalStorage
const LOCAL_STORAGE_KEY = 'db_categorias';

// --- FUNÇÕES AUXILIARES DE BANCO DE DADOS (LOCALSTORAGE) ---

// READ (Buscar dados)
function getCategorias() {
    const data = localStorage.getItem(LOCAL_STORAGE_KEY);
    return data ? JSON.parse(data) : [];
}

// Salvar a lista atualizada no LocalStorage
function setCategorias(categorias) {
    localStorage.setItem(LOCAL_STORAGE_KEY, JSON.stringify(categorias));
}

// --- OPERAÇÕES DO CRUD ---

// 1. READ & RENDER (Listar na tabela)
function renderTabela() {
    const categorias = getCategorias();
    tbody.innerHTML = '';

    categorias.forEach((categoria) => {
        const tr = document.createElement('tr');
        
        // Formata a classe da badge com base no status (ativo/inativo)
        const classeBadge = categoria.status.toLowerCase() === 'ativo' ? 'ativo' : 'inativo';

        tr.innerHTML = `
            <td>${String(categoria.id).padStart(2, '0')}</td>
            <td>${categoria.nome}</td>
            <td><span class="badge ${classeBadge}">${categoria.status}</span></td>
            <td>
                <button class="btn-icon" onclick="editarCategoria(${categoria.id})">
                    <i class="fa-solid fa-pen"></i>
                </button>
                <button class="btn-icon" style="color: red; margin-left: 8px;" onclick="deletarCategoria(${categoria.id})">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    });

    totalRegistros.textContent = `Total de registros: ${categorias.length}`;
}

// 2. CREATE / UPDATE (Salvar ou Atualizar)
function salvarCategoria() {
    const nome = inputNome.value.trim();
    const status = selectStatus.value;
    const id = inputId.value;

    if (!nome) {
        alert('Por favor, preencha o nome da categoria.');
        return;
    }

    let categorias = getCategorias();

    if (id) {
        // Modo Edição (Update)
        categorias = categorias.map(cat => {
            if (cat.id === parseInt(id)) {
                return { ...cat, nome, status };
            }
            return cat;
        });
    } else {
        // Modo Cadastro (Create)
        // Gera um ID incremental baseado no último ID existente
        const novoId = categorias.length > 0 ? Math.max(...categorias.map(c => c.id)) + 1 : 1;
        
        const novaCategoria = {
            id: novoId,
            nome: nome,
            status: status
        };
        categorias.push(novaCategoria);
    }

    setCategorias(categorias);
    fecharModal();
    renderTabela();
}

// 3. EDIT (Preparar os dados para alteração)
window.editarCategoria = function(id) {
    const categorias = getCategorias();
    const categoria = categorias.find(cat => cat.id === id);

    if (categoria) {
        modalTitulo.textContent = 'Editar Categoria';
        inputId.value = categoria.id;
        inputNome.value = categoria.nome;
        selectStatus.value = categoria.status;
        
        modal.style.display = 'block';
    }
}

// 4. DELETE (Excluir registro)
window.deletarCategoria = function(id) {
    if (confirm('Tem certeza que deseja excluir esta categoria?')) {
        let categorias = getCategorias();
        categorias = categorias.filter(cat => cat.id !== id);
        
        setCategorias(categorias);
        renderTabela();
    }
}

// --- CONTROLE DO MODAL ---

function abrirModalNovo() {
    modalTitulo.textContent = 'Nova Categoria';
    inputId.value = ''; // Limpa o ID para indicar novo cadastro
    inputNome.value = '';
    selectStatus.value = 'Ativo';
    modal.style.display = 'block';
}

function fecharModal() {
    modal.style.display = 'none';
}

// --- EVENTOS ---

btnNovaCategoria.addEventListener('click', abrirModalNovo);
btnFechar.addEventListener('click', fecharModal);
btnSalvar.addEventListener('click', salvarCategoria);

// Fecha o modal se o usuário clicar fora da caixinha branca
window.addEventListener('click', (e) => {
    if (e.target === modal) fecharModal();
});

// Inicializa a tabela ao carregar a página
document.addEventListener('DOMContentLoaded', renderTabela);