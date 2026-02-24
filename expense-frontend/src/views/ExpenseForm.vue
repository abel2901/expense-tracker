<script setup>
import { ref, onMounted } from "vue";
import { api } from "../services/api";

const mostrarModal = ref(false);

const description = ref("");
const amount = ref("");
const date = ref("");
const categoryId = ref("");
const categories = ref([]);

// Carregar categorias
async function carregarCategorias() {
  try {
    categories.value = await api.listarCategorias();
  } catch (error) {
    console.error("Erro ao carregar categorias:", error);
  }
}

onMounted(() => {
  carregarCategorias();
});

function abrirModal() {
  mostrarModal.value = true;
}

function fecharModal() {
  mostrarModal.value = false;
}

const createExpense = async () => {
  try {
    await api.criarGasto({
      description: description.value,
      amount: parseFloat(amount.value),
      date: date.value,
      categoryId: parseInt(categoryId.value)
    });

    alert("Gasto criado com sucesso!");

    // limpar formulário
    description.value = "";
    amount.value = "";
    date.value = "";
    categoryId.value = "";

    fecharModal();

  } catch (error) {
    console.error("Erro ao criar gasto:", error);
    alert("Erro ao criar gasto");
  }
};
</script>

<template>
  <div class="mt-6">
    <!-- BOTÃO PARA ABRIR MODAL -->
    <button
      @click="abrirModal"
      class="bg-green-600 text-white px-4 py-2 rounded-xl shadow hover:bg-green-700 transition"
    >
      + Adicionar despesa
    </button>

    <!-- MODAL -->
    <div
      v-if="mostrarModal"
      class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50"
    >
      <!-- CARD DO MODAL -->
      <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h2 class="text-xl font-bold mb-4 text-gray-800">
          Criar Novo Gasto
        </h2>

        <!-- DESCRIÇÃO -->
        <input
          v-model="description"
          placeholder="Descrição"
          class="w-full border rounded-lg p-2 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <!-- VALOR -->
        <input
          v-model="amount"
          type="number"
          placeholder="Valor"
          class="w-full border rounded-lg p-2 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <!-- DATA -->
        <input
          v-model="date"
          type="date"
          class="w-full border rounded-lg p-2 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <!-- CATEGORIAS -->
        <select
          v-model="categoryId"
          class="w-full border rounded-lg p-2 mb-4 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="">Selecione uma categoria</option>
          <option
            v-for="cat in categories"
            :key="cat.Id"
            :value="cat.Id"
          >
            {{ cat.Category }}
          </option>
        </select>

        <!-- BOTÕES -->
        <div class="flex justify-end gap-2">
          <button
            @click="fecharModal"
            class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition"
          >
            Cancelar
          </button>

          <button
            @click="createExpense"
            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition"
          >
            Salvar
          </button>
        </div>
      </div>
    </div>
  </div>
</template>