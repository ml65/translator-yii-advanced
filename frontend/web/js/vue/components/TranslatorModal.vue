<template>
  <div class="modal fade" ref="modalElement" tabindex="-1" aria-labelledby="translatorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="translatorModalLabel">{{ translator ? translator.name : 'Информация о переводчике' }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" v-if="translator">
          <div class="mb-3">
            <h6>Имя:</h6>
            <p>{{ translator.name }}</p>
          </div>
          <div class="mb-3">
            <h6>Email:</h6>
            <p><a :href="'mailto:' + translator.email">{{ translator.email }}</a></p>
          </div>
          <div class="mb-3">
            <h6>Языки:</h6>
            <p>{{ languagesList || 'Не указаны' }}</p>
          </div>
          <div class="mb-3">
            <h6>График работы:</h6>
            <p>
              <span v-if="translator.works_weekdays" class="badge bg-primary">Будни</span>
              <span v-if="translator.works_weekends" class="badge bg-success">Выходные</span>
              <span v-if="!translator.works_weekdays && !translator.works_weekends" class="text-muted">Не указан</span>
            </p>
          </div>
          <hr>
          <div class="mb-3">
            <h6>Календарь занятости:</h6>
            <Calendar
              :translator-id="translator.id"
              :busy-dates-url="busyDatesUrl"
            />
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Calendar from './Calendar.vue';

export default {
  name: 'TranslatorModal',
  components: {
    Calendar
  },
  props: {
    translator: {
      type: Object,
      default: null
    },
    busyDatesUrl: {
      type: String,
      required: true
    }
  },
  data() {
    return {
      modal: null
    }
  },
  computed: {
    languagesList() {
      if (!this.translator || !this.translator.languages) {
        return null;
      }
      return Object.values(this.translator.languages).join(', ');
    }
  },
  mounted() {
    this.$nextTick(() => {
      if (typeof bootstrap !== 'undefined' && this.$refs.modalElement) {
        this.modal = new bootstrap.Modal(this.$refs.modalElement);
      }
    });
  },
  watch: {
    translator(newVal) {
      if (newVal) {
        this.$nextTick(() => {
          if (!this.modal && typeof bootstrap !== 'undefined' && this.$refs.modalElement) {
            this.modal = new bootstrap.Modal(this.$refs.modalElement);
          }
          if (this.modal) {
            this.modal.show();
          }
        });
      }
    }
  },
  methods: {
    show() {
      if (this.modal) {
        this.modal.show();
      }
    },
    hide() {
      if (this.modal) {
        this.modal.hide();
      }
    }
  }
}
</script>

