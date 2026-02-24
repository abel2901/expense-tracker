<template>
  <div class="grafico-container">
    <h2>Resumo Financeiro</h2>

    <div class="valores">
      <p>Receitas: {{ totalReceitas }}</p>
      <p>Gastos: {{ totalGastos }}</p>
    </div>

    <canvas ref="graficoCanvas"></canvas>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from "vue";
import Chart from "chart.js/auto";

// 👉 Recebe os dados como props
const props = defineProps({
  receitas: {
    type: Number,
    required: true,
  },
  gastos: {
    type: Number,
    required: true,
  },
});

const graficoCanvas = ref(null);
let chartInstance = null;

const criarGrafico = () => {
  if (chartInstance) {
    chartInstance.destroy();
  }

  chartInstance = new Chart(graficoCanvas.value, {
    type: "bar",
    data: {
      labels: ["Receitas", "Gastos"],
      datasets: [
        {
          label: "Valor Total",
          data: [props.receitas, props.gastos],
          backgroundColor: ["green", "red"],
        },
      ],
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: false,
        },
      },
    },
  });
};

onMounted(() => {
  criarGrafico();
});

// Atualiza o gráfico quando mudar
watch(() => [props.receitas, props.gastos], () => {
  criarGrafico();
});
</script>

<style scoped>
.grafico-container {
  max-width: 600px;
  margin: auto;
}

.valores {
  display: flex;
  justify-content: space-between;
  margin-bottom: 20px;
}
</style>