<template>
  <div class="app-container">
      <h3>Заметки</h3>
      <ul class="notes-list">
        <li
          v-for="(note, index) in notes"
          :key="index"
          @click="editNote(index)"
          :class="{ active: editingIndex === index }"
        >
          <span class="note-preview">
            {{ note.text.substring(0, 30) }}{{ note.text.length > 30 ? '...' : '' }}
          </span>
          <button @click.stop="deleteNote(index)" class="delete-btn">🗑️</button>
        </li>
      </ul>

    <div class="editor">
      <textarea
        v-model="currentText"
        placeholder="Введите текст заметки..."
        rows="10"
      ></textarea>
      <div class="editor-buttons">
        <button @click="saveNote" class="save-btn">
          {{ editingIndex !== null ? 'Сохранить' : 'Добавить' }}
        </button>
        <!-- Опционально: кнопка "Отмена" при редактировании -->
        <button
          v-if="editingIndex !== null"
          @click="cancelEdit"
          class="cancel-btn"
        >
          Отмена
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'NoteApp',
  data() {
    return {
      notes: [],
      currentText: '',
      editingIndex: null
    }
  },
  mounted() {
    const saved = localStorage.getItem('notes');
    if (saved) {
      try {
        this.notes = JSON.parse(saved);
      } catch (e) {
        console.error('Ошибка при загрузке заметок:', e);
        this.notes = [];
      }
    }
  },
  methods: {
    editNote(index) {
      this.editingIndex = index;
      this.currentText = this.notes[index].text;
    },
    saveNote() {
      if (!this.currentText.trim()) return;

      if (this.editingIndex !== null) {
        this.notes[this.editingIndex].text = this.currentText;
        this.editingIndex = null;
      } else {
        this.notes.push({ text: this.currentText });
      }

      this.currentText = '';
      this.saveToStorage();
    },
    deleteNote(index) {
      // Опционально: подтверждение
      if (!confirm('Удалить заметку?')) return;

      this.notes.splice(index, 1);

      // Если удалили редактируемую заметку — сбросим состояние
      if (this.editingIndex === index) {
        this.currentText = '';
        this.editingIndex = null;
      } else if (this.editingIndex !== null && this.editingIndex > index) {
        // Сдвинули индексы — скорректируем
        this.editingIndex -= 1;
      }

      this.saveToStorage();
    },
    cancelEdit() {
      this.editingIndex = null;
      this.currentText = '';
    },
    saveToStorage() {
      localStorage.setItem('notes', JSON.stringify(this.notes));
    }
  }
}
</script>

<style scoped>
.app-container {
  display: flex;
  justify-content: center;
  flex-direction: column;
  height: 50%;
  font-family: Arial, sans-serif;
}

.sidebar {
  width: 300px;
  background: #faf5ff;
  padding: 20px;
  border-right: 1px solid #ddd;
  overflow-y: auto;
}

.notes-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.notes-list li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px;
  margin-bottom: 8px;
  background: white;
  border: 1px solid #ddd;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.2s;
}

.notes-list li:hover {
  background: #e4eca6;
}

.notes-list li.active {
  background: #e4eca6;
  border-color: #b8c45e;
}

.note-preview {
  flex: 1;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.delete-btn {
  background: none;
  border: none;
  color: #ef4444;
  cursor: pointer;
  font-size: 18px;
  padding: 4px;
  margin-left: 8px;
  opacity: 0.6;
}

.delete-btn:hover {
  opacity: 1;
  color: #dc2626;
}

.editor {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

textarea {
  padding: 12px;
  border: 1px solid #b8c45e;
  border-radius: 8px;
  resize: vertical;
  font-size: 16px;
}

.editor-buttons {
  display: flex;
  gap: 10px;
}

.save-btn,
.cancel-btn {
  padding: 12px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
}

.save-btn {
  background: #effe7d;
  color: black;
  flex: 1;
}

.save-btn:hover {
  background: #b8c45e;
}

.cancel-btn {
  background: #e74c3c;
  color: black;
}

.cancel-btn:hover {
  background: #a8382c;
}
</style>