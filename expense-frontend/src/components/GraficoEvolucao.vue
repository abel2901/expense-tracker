<script setup>
import { computed } from "vue";
import { Bar } from "vue-chartjs";
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale
} from "chart.js";

ChartJS.register(
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale
);

const props = defineProps({
  dados: {
    type: Array,
    default: () => []
  }
});

// Agrupar por data
const agrupado = computed(() => {
  const mapa = {};

  props.dados.forEach(item => {
    const data = item.date.split("T")[0];

    if (!mapa[data]) {
      mapa[data] = { receita: 0, gasto: 0 };
    }

    if (item.tipo === "receita") {
      mapa[data].receita += Number(item.amount);
    }

    if (item.tipo === "gasto") {
      mapa[data].gasto += Number(item.amount);
    }
  });

  const datas = Object.keys(mapa).sort(
    (a, b) => new Date(a) - new Date(b)
  );

  return {
    labels: datas,
    receitas: datas.map(d => mapa[d].receita),
    gastos: datas.map(d => mapa[d].gasto)
  };
});

const chartData = computed(() => ({
  labels: agrupado.value.labels,
  datasets: [
    {
      label: "Receitas",
      backgroundColor: "#22c55e",
      data: agrupado.value.receitas
    },
    {
      label: "Gastos",
      backgroundColor: "#ef4444",
      data: agrupado.value.gastos
    }
  ]
}));

const chartOptions = {
  responsive: true,
  plugins: {
    legend: { position: "top" },
    title: {
      display: true,
      text: "Evolução Financeira"
    }
  }
};
</script>

<template>
  <div class="bg-white p-6 rounded-2xl shadow mt-6">
    <Bar :data="chartData" :options="chartOptions" />
  </div>
</template>