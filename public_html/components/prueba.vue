<template>
  <div class="interactive-demo">
    <h1>✨ Componente Interactivo Vue.js</h1>
    
    <!-- SECCIÓN 1: CONTADOR BÁSICO -->
    <div class="card">
      <h2>🔢 Contador Interactivo</h2>
      <p class="counter">{{ count }}</p>
      <div class="button-group">
        <button @click="decrement" :disabled="count <= 0">-</button>
        <button @click="reset">Reset</button>
        <button @click="increment">+</button>
      </div>
    </div>

    <!-- SECCIÓN 2: LISTA DE TAREAS (TODO LIST) -->
    <div class="card">
      <h2>✅ Lista de Tareas</h2>
      
      <div class="input-group">
        <input 
          v-model="newTask" 
          @keyup.enter="addTask"
          placeholder="Escribe una nueva tarea..."
          type="text"
        >
        <button @click="addTask" :disabled="!newTask.trim()">Agregar</button>
      </div>

      <div v-if="tasks.length === 0" class="empty-state">
        No hay tareas pendientes 🎉
      </div>

      <ul class="task-list">
        <li v-for="(task, index) in tasks" :key="index" class="task-item">
          <input 
            type="checkbox" 
            v-model="task.completed"
            @change="updateTaskStats"
          >
          <span :class="{ completed: task.completed }">{{ task.text }}</span>
          <button @click="removeTask(index)" class="delete-btn">🗑️</button>
        </li>
      </ul>

      <div v-if="tasks.length > 0" class="task-stats">
        <p>Tareas completadas: {{ completedTasks }} / {{ tasks.length }}</p>
        <progress :value="completedTasks" :max="tasks.length"></progress>
      </div>
    </div>

    <!-- SECCIÓN 3: BUSCADOR Y FILTRO -->
    <div class="card">
      <h2>🔍 Buscador en Tiempo Real</h2>
      
      <div class="input-group">
        <input 
          v-model="searchQuery" 
          placeholder="Buscar frutas..."
          type="text"
        >
      </div>

      <div class="items-grid">
        <div 
          v-for="(item, index) in filteredItems" 
          :key="index"
          class="item-card"
          @click="selectItem(item)"
          :class="{ selected: selectedItem === item }"
        >
          {{ item }}
        </div>
      </div>

      <div v-if="selectedItem" class="selected-info">
        Has seleccionado: <strong>{{ selectedItem }}</strong>
      </div>
    </div>

    <!-- SECCIÓN 4: FORMULARIO CON VALIDACIÓN -->
    <div class="card">
      <h2>📝 Formulario Simple</h2>
      
      <form @submit.prevent="submitForm">
        <div class="form-group">
          <label for="name">Nombre:</label>
          <input 
            id="name"
            v-model="form.name"
            @input="validateForm"
            type="text"
            placeholder="Tu nombre"
          >
          <span v-if="formErrors.name" class="error">{{ formErrors.name }}</span>
        </div>

        <div class="form-group">
          <label for="email">Email:</label>
          <input 
            id="email"
            v-model="form.email"
            @input="validateForm"
            type="email"
            placeholder="tu@email.com"
          >
          <span v-if="formErrors.email" class="error">{{ formErrors.email }}</span>
        </div>

        <div class="form-group">
          <label for="age">Edad:</label>
          <input 
            id="age"
            v-model.number="form.age"
            @input="validateForm"
            type="number"
            min="1"
            max="120"
          >
          <span v-if="formErrors.age" class="error">{{ formErrors.age }}</span>
        </div>

        <button type="submit" :disabled="!isFormValid">Enviar</button>
      </form>

      <div v-if="formSubmitted" class="success-message">
        ¡Formulario enviado con éxito!
      </div>
    </div>

    <!-- SECCIÓN 5: COLOR PICKER INTERACTIVO -->
    <div class="card">
      <h2>🎨 Cambiador de Color</h2>
      
      <div class="color-controls">
        <input 
          type="color" 
          v-model="bgColor"
          @input="changeColor"
        >
        <input 
          type="range" 
          v-model="opacity"
          min="0"
          max="1"
          step="0.1"
        >
        <span>Opacidad: {{ opacity }}</span>
      </div>

      <div class="color-preview" :style="previewStyle">
        <p>Vista previa del color</p>
        <p>{{ bgColor }} - {{ opacity }}</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'InteractiveDemo',
  
  data() {
    return {
      // Contador
      count: 0,
      
      // Lista de tareas
      newTask: '',
      tasks: [
        { text: 'Aprender Vue.js', completed: false },
        { text: 'Hacer un proyecto interactivo', completed: true },
        { text: 'Practicar componentes', completed: false }
      ],
      
      // Buscador
      searchQuery: '',
      items: ['Manzana', 'Banana', 'Naranja', 'Fresa', 'Uva', 'Pera', 'Sandía', 'Melón', 'Kiwi', 'Mango'],
      selectedItem: '',
      
      // Formulario
      form: {
        name: '',
        email: '',
        age: null
      },
      formErrors: {
        name: '',
        email: '',
        age: ''
      },
      isFormValid: false,
      formSubmitted: false,
      
      // Color picker
      bgColor: '#42b883',
      opacity: 0.8
    }
  },
  
  computed: {
    // Filtrar items basado en la búsqueda
    filteredItems() {
      if (!this.searchQuery) return this.items
      return this.items.filter(item => 
        item.toLowerCase().includes(this.searchQuery.toLowerCase())
      )
    },
    
    // Calcular tareas completadas
    completedTasks() {
      return this.tasks.filter(task => task.completed).length
    },
    
    // Estilo para el preview de color
    previewStyle() {
      return {
        backgroundColor: this.bgColor,
        opacity: this.opacity,
        padding: '20px',
        borderRadius: '8px',
        transition: 'all 0.3s ease'
      }
    }
  },
  
  methods: {
    // Métodos del contador
    increment() {
      this.count++
    },
    decrement() {
      if (this.count > 0) this.count--
    },
    reset() {
      this.count = 0
    },
    
    // Métodos de la lista de tareas
    addTask() {
      if (this.newTask.trim()) {
        this.tasks.push({
          text: this.newTask,
          completed: false
        })
        this.newTask = ''
      }
    },
    removeTask(index) {
      this.tasks.splice(index, 1)
    },
    updateTaskStats() {
      // Este método se llama automáticamente por el v-model
      console.log('Estadísticas actualizadas')
    },
    
    // Método para seleccionar item
    selectItem(item) {
      this.selectedItem = item
      alert(`Has seleccionado: ${item}`)
    },
    
    // Métodos del formulario
    validateForm() {
      this.formErrors = {
        name: '',
        email: '',
        age: ''
      }
      
      // Validar nombre
      if (!this.form.name) {
        this.formErrors.name = 'El nombre es requerido'
      } else if (this.form.name.length < 3) {
        this.formErrors.name = 'El nombre debe tener al menos 3 caracteres'
      }
      
      // Validar email
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      if (!this.form.email) {
        this.formErrors.email = 'El email es requerido'
      } else if (!emailRegex.test(this.form.email)) {
        this.formErrors.email = 'Email inválido'
      }
      
      // Validar edad
      if (!this.form.age) {
        this.formErrors.age = 'La edad es requerida'
      } else if (this.form.age < 18) {
        this.formErrors.age = 'Debes ser mayor de 18 años'
      } else if (this.form.age > 100) {
        this.formErrors.age = 'Edad máxima 100 años'
      }
      
      // Verificar si el formulario es válido
      this.isFormValid = !this.formErrors.name && 
                        !this.formErrors.email && 
                        !this.formErrors.age &&
                        this.form.name &&
                        this.form.email &&
                        this.form.age
    },
    
    submitForm() {
      if (this.isFormValid) {
        this.formSubmitted = true
        console.log('Formulario enviado:', this.form)
        
        // Resetear formulario después de 3 segundos
        setTimeout(() => {
          this.formSubmitted = false
          this.form = { name: '', email: '', age: null }
          this.isFormValid = false
        }, 3000)
      }
    },
    
    // Método para cambiar color
    changeColor() {
      console.log('Color cambiado a:', this.bgColor)
    }
  },
  
  mounted() {
    console.log('Componente interactivo montado')
  }
}
</script>

<style scoped>
.interactive-demo {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  font-family: 'Arial', sans-serif;
}

h1 {
  color: #2c3e50;
  text-align: center;
  margin-bottom: 30px;
}

.card {
  background: white;
  border-radius: 10px;
  padding: 20px;
  margin-bottom: 20px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  border: 1px solid #e0e0e0;
}

.card h2 {
  color: #42b883;
  margin-top: 0;
  margin-bottom: 15px;
  font-size: 1.3em;
}

/* Estilos del contador */
.counter {
  font-size: 3em;
  font-weight: bold;
  text-align: center;
  color: #2c3e50;
  margin: 15px 0;
}

.button-group {
  display: flex;
  gap: 10px;
  justify-content: center;
}

button {
  background-color: #42b883;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 16px;
  transition: background-color 0.3s;
}

button:hover:not(:disabled) {
  background-color: #3aa876;
}

button:disabled {
  background-color: #cccccc;
  cursor: not-allowed;
}

button.delete-btn {
  background-color: #ff6b6b;
  padding: 5px 10px;
}

button.delete-btn:hover {
  background-color: #ff5252;
}

/* Estilos del input */
.input-group {
  display: flex;
  gap: 10px;
  margin-bottom: 15px;
}

input[type="text"],
input[type="email"],
input[type="number"] {
  flex: 1;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 14px;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="number"]:focus {
  outline: none;
  border-color: #42b883;
  box-shadow: 0 0 5px rgba(66, 184, 131, 0.3);
}

/* Estilos de la lista de tareas */
.task-list {
  list-style: none;
  padding: 0;
}

.task-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px;
  border-bottom: 1px solid #eee;
}

.task-item:last-child {
  border-bottom: none;
}

.completed {
  text-decoration: line-through;
  color: #999;
}

.task-stats {
  margin-top: 15px;
  padding-top: 15px;
  border-top: 2px dashed #eee;
}

progress {
  width: 100%;
  height: 10px;
  border-radius: 5px;
}

.empty-state {
  text-align: center;
  color: #999;
  padding: 20px;
}

/* Estilos del grid de items */
.items-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
  gap: 10px;
  margin: 15px 0;
}

.item-card {
  background: #f0f0f0;
  padding: 10px;
  text-align: center;
  border-radius: 5px;
  cursor: pointer;
  transition: all 0.3s;
}

.item-card:hover {
  background: #42b883;
  color: white;
  transform: scale(1.05);
}

.item-card.selected {
  background: #2c3e50;
  color: white;
}

.selected-info {
  text-align: center;
  padding: 10px;
  background: #e8f5e9;
  border-radius: 5px;
}

/* Estilos del formulario */
.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  margin-bottom: 5px;
  color: #666;
  font-weight: bold;
}

.error {
  color: #ff6b6b;
  font-size: 12px;
  margin-top: 5px;
  display: block;
}

.success-message {
  background: #42b883;
  color: white;
  padding: 10px;
  border-radius: 5px;
  text-align: center;
  margin-top: 15px;
  animation: fadeIn 0.5s;
}

/* Estilos del color picker */
.color-controls {
  display: flex;
  gap: 15px;
  align-items: center;
  margin-bottom: 15px;
  flex-wrap: wrap;
}

input[type="color"] {
  width: 50px;
  height: 50px;
  border: 2px solid #ddd;
  border-radius: 5px;
  cursor: pointer;
}

input[type="range"] {
  flex: 1;
}

.color-preview {
  color: white;
  text-shadow: 1px 1px 2px black;
}

/* Animaciones */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Responsive */
@media (max-width: 600px) {
  .interactive-demo {
    padding: 10px;
  }
  
  .button-group {
    flex-direction: column;
  }
  
  .input-group {
    flex-direction: column;
  }
  
  .color-controls {
    flex-direction: column;
    align-items: stretch;
  }
}
</style>