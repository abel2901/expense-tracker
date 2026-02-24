<script setup>
import { ref, onMounted } from "vue";
import { api } from "../services/api";
import { Chart, PieController, ArcElement, Tooltip, Legend } from "chart.js";

Chart.register(PieController, ArcElement, Tooltip, Legend);

const chartCanvas = ref(null);
const gastos = ref([]);

onMounted(async () => {
  try {
    gastos.value = await api.listarGastos();
    criarGrafico();
  } catch (error) {
    console.error("Erro ao carregar gastos:", error);
  }
});

function gerarCores(qtd) {
  const cores = [];

  for (let i = 0; i < qtd; i++) {
    const hue = Math.floor(Math.random() * 360);
    cores.push(`hsl(${hue}, 70%, 60%)`);
  }

  return cores;
}

function criarGrafico() {
  if (!gastos.value.length) return;

  const categorias = {};

  gastos.value.forEach(gasto => {
    const categoria = gasto.categoryName || "Sem Categoria";
    const valor = Number(gasto.amount || 0);

    if (!categorias[categoria]) {
      categorias[categoria] = 0;
    }

    categorias[categoria] += valor;
  });

  const labels = Object.keys(categorias);
  const valores = Object.values(categorias);
  const cores = gerarCores(labels.length);

  new Chart(chartCanvas.value, {
    type: "pie",
    data: {
      labels,
      datasets: [{
        data: valores,
        backgroundColor: cores
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: "bottom"
        }
      }
    }
  });
}
</script>

<template>
  <div class="bg-white p-6 rounded-2xl shadow mt-6">
    <canvas ref="chartCanvas"></canvas>
  </div>
</template>