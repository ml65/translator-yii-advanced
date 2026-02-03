<template>
  <div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 clickable-card" @click="$emit('card-clicked', translator)" style="cursor: pointer;">
      <div class="card-body">
        <h5 class="card-title">{{ translator.name }}</h5>
        <p class="card-text">
          <strong>Языки:</strong><br>
          <span v-if="languagesList">{{ languagesList }}</span>
          <span v-else class="text-muted">Не указаны</span>
        </p>
        <p class="card-text">
          <strong>График работы:</strong><br>
          <span v-if="scheduleList" v-html="scheduleList"></span>
          <span v-else class="text-muted">Не указан</span>
        </p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TranslatorCard',
  props: {
    translator: {
      type: Object,
      required: true
    }
  },
  computed: {
    languagesList() {
      if (!this.translator.languages || Object.keys(this.translator.languages).length === 0) {
        return null;
      }
      return Object.values(this.translator.languages).join(', ');
    },
    scheduleList() {
      const schedule = [];
      if (this.translator.works_weekdays) {
        schedule.push('<span class="badge bg-primary">Будни</span>');
      }
      if (this.translator.works_weekends) {
        schedule.push('<span class="badge bg-success">Выходные</span>');
      }
      return schedule.length > 0 ? schedule.join(' ') : null;
    }
  }
}
</script>

<style scoped>
.clickable-card {
  transition: transform 0.2s, box-shadow 0.2s;
}

.clickable-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}
</style>

