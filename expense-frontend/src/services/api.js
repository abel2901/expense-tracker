const BASE_URL = "http://localhost:8000";

export const api = {
  async listarGastos() {
    const response = await fetch(`${BASE_URL}/expenses`);
    if (!response.ok) {
      throw new Error("Erro ao buscar gastos");
    }
    return await response.json();
  },

  async criarGasto(data) {
    const response = await fetch(`${BASE_URL}/expenses`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(data),
    });

    if (!response.ok) {
      throw new Error("Erro ao criar gasto");
    }

    return await response.json();
  },

  async deletarGasto(id) {
    const response = await fetch(`${BASE_URL}/expenses/${id}`, {
      method: "DELETE",
    });

    if (!response.ok) {
      throw new Error("Erro ao deletar gasto");
    }
  },

  async atualizarGasto(id, data) {
  const response = await fetch(`${BASE_URL}/expenses/${id}`, {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(data),
    });

    if (!response.ok) {
      throw new Error("Erro ao atualizar gasto");
    }

    return await response.json();
  },

  async listarCategorias() {
    const response = await fetch(`${BASE_URL}/categories`);
    if (!response.ok) {
      throw new Error("Erro ao buscar gastos");
    }
    return await response.json();
  },

  async listarRenda() {
    const response = await fetch(`${BASE_URL}/incomes`);
    if (!response.ok) {
      throw new Error("Erro ao buscar gastos");
    }
    return await response.json();
  },
};