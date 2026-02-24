<script setup>
import { ref, onMounted, computed } from "vue";
import { api } from "../services/api";
import PieChart from "@/components/PieChart.vue";
import ResumoBalanco from "@/components/ResumoBalanco.vue";

const gastos = ref([]);
const renda = ref([]); // já está certo

onMounted(async () => {
  try {
    const response = await api.listarGastos();
    const rendaResponse = await api.listarRenda();

    gastos.value = response || []; 
    renda.value = rendaResponse || [];
  } catch (error) {
    console.error("Erro ao carregar gastos:", error);
    gastos.value = []; // evita quebrar a UI
    renda.value = [];
  }
});

const totalGastos = computed(() => {
  if (!Array.isArray(gastos.value)) return 0; // 🛡️ proteção

  return gastos.value.reduce((total, gasto) => {
    return total + Number(gasto.amount || 0);
  }, 0);
});

const totalPatrimonio = computed(() => {
  if (!Array.isArray(renda.value)) return 0; 

  return renda.value.reduce((total, renda) => {
    return total + Number(renda.amount || 0);
  }, 0);
});

// const totalReceitas = computed(() =>
//   gastos
//     .filter(g => g.tipo === "receita")
//     .reduce((acc, g) => acc + g.valor, 0)
// );

// const totalGastosBarra = computed(() =>
//   gastos
//     .filter(g => g.tipo === "gasto")
//     .reduce((acc, g) => acc + g.valor, 0)
// );
</script>

<template>
  <div class="columns-2">
    <div class="bg-gray-200 rounded-xl p-6 shadow">
      <p class="text-gray-600">Patrimônio</p>
      <h2 class="text-2xl font-bold text-gray-800">
        R$ {{ totalPatrimonio.toFixed(2) - totalGastos.toFixed(2)}}
      </h2>
    </div>
    <div class="bg-gray-200 rounded-xl p-6 shadow">
      <p class="text-gray-600">Total de gastos</p>
      <h2 class="text-2xl font-bold text-gray-800">
        R$ {{ totalGastos.toFixed(2) }}
      </h2>
    </div>
  </div>
  <div class="bg-white p-6 rounded-2xl shadow mt-6 w-full max-w-md mx-auto">
    <h2 class="text-xl font-semibold mb-4 text-center">
      Distribuição de Gastos
    </h2>
    <!-- Container com altura controlada -->
    <div class="relative h-64">
      <PieChart />
      <!-- <ResumoBalanco :receitas="totalReceitas" :gastos="totalGastos" /> -->
    </div>
  </div>
</template>


