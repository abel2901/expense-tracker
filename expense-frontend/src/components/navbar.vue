<template>
  <nav class="bg-slate-900 text-white shadow-lg">
    <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
      
      <h1 class="text-xl font-bold">
        💰 Expense Tracker
      </h1>

      <div class="flex gap-6">
        <router-link 
          to="/Dashboard" 
          class="hover:text-green-400 transition">
          Dashboard
        </router-link>

        <router-link 
          to="/ListarGastos" 
          class="hover:text-green-400 transition">
          Listar Gastos
        </router-link>
      </div>
    </div>
  </nav>
</template>