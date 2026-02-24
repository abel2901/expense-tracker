<script setup>
import { ref, onMounted, computed } from "vue";
import { api } from "../services/api";
import ExpenseForm from "./ExpenseForm.vue";
import GraficoEvolucao from "@/components/GraficoEvolucao.vue";

// LISTAS
const gastos = ref([]);
const receitas = ref([]);
const categorias = ref([]);
const dataInicio = ref("");
const dataFim = ref("");
const categoriaFiltro = ref("");

// CONTROLE DE UI
const mostrarModal = ref(false);
const gastoSelecionado = ref(null);
const filtro = ref("todos"); // todos | receitas | gastos

// FORM DE EDIÇÃO
const form = ref({
  description: "",
  amount: "",
  date: "",
  categoryId: ""
});

// CARREGAMENTO INICIAL
onMounted(async () => {
  await Promise.all([
    carregarGastos(),
    carregarCategorias(),
    carregarReceitas()
  ]);
});

// API CALLS
async function carregarGastos() {
  gastos.value = await api.listarGastos();
}

async function carregarReceitas() {
  receitas.value = await api.listarRenda();
}

async function carregarCategorias() {
  try {
    categorias.value = await api.listarCategorias();
  } catch (error) {
    console.error("Erro ao carregar categorias:", error);
  }
}

// HISTÓRICO UNIFICADO (GASTOS + RECEITAS)
const historico = computed(() => {
  const gastosFormatados = gastos.value.map(g => ({
    ...g,
    tipo: "gasto"
  }));

  const receitasFormatadas = receitas.value.map(r => ({
    ...r,
    tipo: "receita"
  }));

  let lista = [...gastosFormatados, ...receitasFormatadas];

 // 🔹 FILTRO POR TIPO
  if (filtro.value === "gastos") {
    lista = lista.filter(item => item.tipo === "gasto");
  }

  if (filtro.value === "receitas") {
    lista = lista.filter(item => item.tipo === "receita");
  }

  // 🔹 FILTRO POR DATA
  if (dataInicio.value) {
    lista = lista.filter(item =>
      new Date(item.date) >= new Date(dataInicio.value)
    );
  }

  if (dataFim.value) {
    lista = lista.filter(item =>
      new Date(item.date) <= new Date(dataFim.value)
    );
  }

  // 🔹 FILTRO POR CATEGORIA
  if (categoriaFiltro.value) {
    lista = lista.filter(item =>
      item.categoryId == categoriaFiltro.value
    );
  }

  return lista.sort((a, b) => new Date(a.date) - new Date(b.date));
});

// MODAL EDITAR
async function abrirModalEditar(gasto) {
  if (!categorias.value.length) {
    await carregarCategorias();
  }

  gastoSelecionado.value = gasto;
  mostrarModal.value = true;

  form.value = {
    description: gasto.description,
    amount: gasto.amount,
    date: gasto.date,
    categoryId: gasto.categoryId || ""
  };
}

function fecharModal() {
  mostrarModal.value = false;
}

// EXCLUIR GASTO
async function excluirGasto(id) {
  if (!confirm("Deseja excluir este gasto?")) return;

  try {
    await api.deletarGasto(id);
    await carregarGastos();
  } catch (error) {
    console.error(error);
    alert("Erro ao excluir");
  }
}

// SALVAR EDIÇÃO
async function salvarEdicao() {
  try {
    await api.atualizarGasto(gastoSelecionado.value.id, form.value);
    fecharModal();
    await carregarGastos();
  } catch (error) {
    console.error(error);
    alert("Erro ao atualizar");
  }
}
</script>

<template>
  <div class="mt-8">
    <div class="flex gap-4 mb-4 flex-wrap">

  <input 
    type="date"
    v-model="dataInicio"
    class="border p-2 rounded-lg"
  />

  <input 
    type="date"
    v-model="dataFim"
    class="border p-2 rounded-lg"
  />

  <select
    v-model="categoriaFiltro"
    class="border p-2 rounded-lg"
  >
    <option value="">Todas categorias</option>
    <option
      v-for="cat in categorias"
      :key="cat.Id"
      :value="cat.Id"
    >
      {{ cat.Category }}
    </option>
  </select>

</div>
    
    <!-- FORM DE CRIAR GASTO -->
    <div class="mt-1">
      <GraficoEvolucao 
  :dados="historico" 
    /> 
      <ExpenseForm />
    </div>

    <h1 class="text-2xl font-bold mb-4">Histórico Financeiro</h1>

    <!-- FILTROS -->
    <div class="flex gap-2 mb-4">
      <button
        @click="filtro = 'todos'"
        :class="[
          'px-4 py-2 rounded-lg font-semibold',
          filtro === 'todos'
            ? 'bg-blue-500 text-white'
            : 'bg-gray-200 hover:bg-gray-300'
        ]"
      >
        Todos
      </button>

      <button
        @click="filtro = 'receitas'"
        :class="[
          'px-4 py-2 rounded-lg font-semibold',
          filtro === 'receitas'
            ? 'bg-green-500 text-white'
            : 'bg-gray-200 hover:bg-gray-300'
        ]"
      >
        Receitas
      </button>

      <button
        @click="filtro = 'gastos'"
        :class="[
          'px-4 py-2 rounded-lg font-semibold',
          filtro === 'gastos'
            ? 'bg-red-500 text-white'
            : 'bg-gray-200 hover:bg-gray-300'
        ]"
      >
        Gastos
      </button>
    </div>

    <!-- TABELA -->
    <div class="bg-white rounded-2xl shadow overflow-x-auto">
      <table class="min-w-full">
        <thead class="bg-gray-100">
          <tr>
            <th class="p-3 text-left">Descrição</th>
            <th class="p-3 text-left">Valor</th>
            <th class="p-3 text-left">Data</th>
            <th class="p-3 text-left">Categoria</th>
            <th class="p-3 text-center">Tipo</th>
            <th class="p-3 text-center">Ações</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="item in historico"
            :key="item.id + item.tipo"
            class="border-b hover:bg-gray-50"
          >
            <td class="p-3">{{ item.description }}</td>

            <td
              class="p-3 font-semibold"
              :class="item.tipo === 'gasto' ? 'text-red-600' : 'text-green-600'"
            >
              {{ item.tipo === 'gasto' ? '-' : '+' }}
              R$ {{ Number(item.amount).toFixed(2) }}
            </td>

            <td class="p-3">{{ item.date }}</td>

            <td class="p-3">
              {{ item.categoryName || item.category || 'Sem categoria' }}
            </td>

            <td class="p-3 text-center">
              <span
                class="px-2 py-1 rounded text-xs font-bold"
                :class="
                  item.tipo === 'gasto'
                    ? 'bg-red-100 text-red-600'
                    : 'bg-green-100 text-green-600'
                "
              >
                {{ item.tipo === 'gasto' ? 'Gasto' : 'Receita' }}
              </span>
            </td>

            <td class="p-3 text-center space-x-2">
              <button
                v-if="item.tipo === 'gasto'"
                @click="abrirModalEditar(item)"
                class="bg-blue-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-600"
              >
                Editar
              </button>

              <button
                v-if="item.tipo === 'gasto'"
                @click="excluirGasto(item.id)"
                class="bg-red-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-red-600"
              >
                Excluir
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- MODAL -->
    <div
      v-if="mostrarModal"
      class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50"
    >
      <div class="bg-white rounded-2xl p-6 w-96 shadow-xl">
        <h2 class="text-xl font-bold mb-4">Editar Gasto</h2>

        <input
          v-model="form.description"
          class="w-full border rounded-lg p-2 mb-3"
          placeholder="Descrição"
        />

        <input
          v-model="form.amount"
          type="number"
          class="w-full border rounded-lg p-2 mb-3"
          placeholder="Valor"
        />

        <input
          v-model="form.date"
          type="date"
          class="w-full border rounded-lg p-2 mb-3"
        />

        <select
          v-model="form.categoryId"
          class="w-full border rounded-lg p-2 mb-3 bg-white"
        >
          <option value="">Selecione uma categoria</option>
          <option
            v-for="cat in categorias"
            :key="cat.Id"
            :value="cat.Id"
          >
            {{ cat.Category }}
          </option>
        </select>

        <div class="flex justify-end gap-2 mt-4">
          <button
            @click="fecharModal"
            class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400"
          >
            Cancelar
          </button>

          <button
            @click="salvarEdicao"
            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600"
          >
            Salvar
          </button>
        </div>
      </div>
    </div>
  </div>
</template>