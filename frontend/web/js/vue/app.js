import { createApp } from 'vue';
import TranslatorList from './components/TranslatorList.vue';

// Инициализация Vue приложения
function initApp() {
  const container = document.getElementById('translator-app');
  if (!container) {
    return;
  }

  const app = createApp({
    components: {
      TranslatorList
    },
    data() {
      return {
        translators: window.translatorsData || [],
        getDetailsUrl: window.getDetailsUrl || '',
        busyDatesUrl: window.busyDatesUrl || ''
      }
    },
    template: `
      <translator-list
        :translators="translators"
        :get-details-url="getDetailsUrl"
        :busy-dates-url="busyDatesUrl"
      ></translator-list>
    `
  });

  app.mount('#translator-app');
}

// Инициализируем при загрузке DOM
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initApp);
} else {
  initApp();
}

