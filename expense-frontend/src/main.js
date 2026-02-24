import { createApp } from 'vue'
import App from './App.vue'
import router from './router' // <- ESSA LINHA É CRÍTICA
import './main.css'

createApp(App).use(router).mount('#app')