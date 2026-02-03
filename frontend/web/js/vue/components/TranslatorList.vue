<template>
  <div class="translator-list">
    <h1>Переводчики</h1>
    
    <div v-if="translators.length === 0" class="alert alert-info">
      <p>Переводчики не найдены.</p>
    </div>
    
    <div v-else class="row">
      <TranslatorCard
        v-for="translator in translators"
        :key="translator.id"
        :translator="translator"
        @card-clicked="openModal"
      />
    </div>
    
    <TranslatorModal
      ref="modal"
      :translator="selectedTranslator"
      :busy-dates-url="busyDatesUrl"
    />
  </div>
</template>

<script>
import TranslatorCard from './TranslatorCard.vue';
import TranslatorModal from './TranslatorModal.vue';

export default {
  name: 'TranslatorList',
  components: {
    TranslatorCard,
    TranslatorModal
  },
  props: {
    translators: {
      type: Array,
      required: true
    },
    getDetailsUrl: {
      type: String,
      required: true
    },
    busyDatesUrl: {
      type: String,
      required: true
    }
  },
  data() {
    return {
      selectedTranslator: null
    }
  },
  methods: {
    openModal(translator) {
      // Загружаем полные данные переводчика
      const url = new URL(this.getDetailsUrl, window.location.origin);
      url.searchParams.set('id', translator.id);
      
      fetch(url.toString())
        .then(response => response.json())
        .then(data => {
          this.selectedTranslator = data;
          this.$nextTick(() => {
            if (this.$refs.modal) {
              this.$refs.modal.show();
            }
          });
        })
        .catch(error => {
          console.error('Error loading translator details:', error);
          alert('Ошибка загрузки данных переводчика');
        });
    }
  }
}
</script>

