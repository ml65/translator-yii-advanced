<template>
  <div class="calendar-wrapper">
    <div class="calendar-header d-flex justify-content-between align-items-center mb-3">
      <button type="button" class="btn btn-sm btn-outline-secondary" @click="prevMonth">
        ← Предыдущий
      </button>
      <h5 class="mb-0">{{ monthYear }}</h5>
      <button type="button" class="btn btn-sm btn-outline-secondary" @click="nextMonth">
        Следующий →
      </button>
    </div>
    <div class="calendar-container">
      <table class="calendar-table">
        <thead>
          <tr>
            <th v-for="day in weekDays" :key="day">{{ day }}</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(week, weekIndex) in calendarWeeks" :key="weekIndex">
            <td
              v-for="(day, dayIndex) in week"
              :key="dayIndex"
              :class="getDayClasses(day)"
            >
              {{ day.day || '' }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="calendar-legend mt-3">
      <div class="legend-item">
        <span class="legend-color has-orders"></span>
        <span>Занятые дни</span>
      </div>
      <div class="legend-item">
        <span class="legend-color today"></span>
        <span>Сегодня</span>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Calendar',
  props: {
    translatorId: {
      type: Number,
      required: true
    },
    busyDatesUrl: {
      type: String,
      required: true
    }
  },
  data() {
    const now = new Date();
    return {
      currentYear: now.getFullYear(),
      currentMonth: now.getMonth() + 1,
      busyDates: [],
      weekDays: ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'],
      monthNames: ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
                   'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь']
    }
  },
  computed: {
    monthYear() {
      return `${this.monthNames[this.currentMonth - 1]} ${this.currentYear}`;
    },
    calendarWeeks() {
      const firstDay = new Date(this.currentYear, this.currentMonth - 1, 1);
      const lastDay = new Date(this.currentYear, this.currentMonth, 0);
      const firstDayWeekday = firstDay.getDay() === 0 ? 7 : firstDay.getDay();
      const daysInMonth = lastDay.getDate();
      const maxWeeks = Math.ceil((daysInMonth + firstDayWeekday - 1) / 7);
      
      const weeks = [];
      let day = 1;
      
      for (let week = 0; week < maxWeeks; week++) {
        const weekDays = [];
        for (let weekday = 1; weekday <= 7; weekday++) {
          if ((week === 0 && weekday < firstDayWeekday) || day > daysInMonth) {
            weekDays.push({ empty: true });
          } else {
            const dateStr = `${this.currentYear}-${String(this.currentMonth).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            weekDays.push({
              day: day,
              dateStr: dateStr,
              isBusy: this.busyDates.includes(dateStr)
            });
            day++;
          }
        }
        weeks.push(weekDays);
      }
      
      return weeks;
    },
    currentDateStr() {
      const now = new Date();
      return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
    }
  },
  mounted() {
    this.loadBusyDates();
  },
  methods: {
    prevMonth() {
      this.currentMonth--;
      if (this.currentMonth < 1) {
        this.currentMonth = 12;
        this.currentYear--;
      }
      this.loadBusyDates();
    },
    nextMonth() {
      this.currentMonth++;
      if (this.currentMonth > 12) {
        this.currentMonth = 1;
        this.currentYear++;
      }
      this.loadBusyDates();
    },
    loadBusyDates() {
      const url = new URL(this.busyDatesUrl, window.location.origin);
      url.searchParams.set('id', this.translatorId);
      url.searchParams.set('year', this.currentYear);
      url.searchParams.set('month', this.currentMonth);
      
      fetch(url.toString())
        .then(response => response.json())
        .then(data => {
          this.busyDates = data.dates || [];
        })
        .catch(error => {
          console.error('Error loading busy dates:', error);
          this.busyDates = [];
        });
    },
    getDayClasses(day) {
      if (day.empty) {
        return 'calendar-day empty';
      }
      
      const classes = ['calendar-day'];
      if (day.isBusy) {
        classes.push('has-orders');
      }
      if (day.dateStr === this.currentDateStr && 
          this.currentYear === new Date().getFullYear() && 
          this.currentMonth === new Date().getMonth() + 1) {
        classes.push('today');
      }
      
      return classes.join(' ');
    }
  },
  watch: {
    translatorId() {
      this.currentYear = new Date().getFullYear();
      this.currentMonth = new Date().getMonth() + 1;
      this.loadBusyDates();
    }
  }
}
</script>

<style scoped>
.calendar-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 0;
}

.calendar-table thead th {
  text-align: center;
  padding: 8px;
  font-weight: bold;
  border-bottom: 2px solid #dee2e6;
  color: #495057;
  font-size: 0.875rem;
}

.calendar-table tbody td {
  text-align: center;
  padding: 10px 5px;
  border: 1px solid #dee2e6;
  vertical-align: middle;
  min-width: 40px;
  height: 40px;
}

.calendar-day.empty {
  background-color: #f8f9fa;
  border: none;
}

.calendar-day.has-orders {
  background-color: #dc3545 !important;
  color: white;
  font-weight: bold;
}

.calendar-day.today {
  border: 2px solid #007bff !important;
  font-weight: bold;
}

.calendar-day.today.has-orders {
  border: 2px solid #0056b3 !important;
}

.calendar-legend {
  font-size: 0.875rem;
}

.legend-item {
  display: flex;
  align-items: center;
  margin-bottom: 5px;
}

.legend-color {
  display: inline-block;
  width: 20px;
  height: 20px;
  margin-right: 8px;
  border: 1px solid #dee2e6;
  border-radius: 3px;
}

.legend-color.has-orders {
  background-color: #dc3545;
}

.legend-color.today {
  background-color: transparent;
  border: 2px solid #007bff;
}
</style>

