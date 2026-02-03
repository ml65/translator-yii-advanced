# Использование API

## Swagger UI

Откройте в браузере:
```
http://y2aa-api.test/swagger
```

или

```
http://api.test/swagger
```

## Прямой вызов эндпойнта

### Проверка доступности переводчиков

**URL:** `GET /translator/check-availability`

**Параметры:**
- `language_id` (integer, обязательный) - ID языка
- `date` (string, обязательный) - Дата в формате YYYY-MM-DD

**Пример запроса:**
```bash
curl "http://y2aa-api.test/translator/check-availability?language_id=1&date=2024-02-15"
```

**Пример ответа (есть переводчики):**
```json
{
  "status": "success",
  "message": "Список переводчиков готов",
  "data": {
    "available_count": 3
  }
}
```

**Пример ответа (нет переводчиков):**
```json
{
  "status": "success",
  "message": "Нет свободных переводчиков",
  "data": {
    "available_count": 0
  }
}
```

## JSON схема OpenAPI

Для получения JSON схемы OpenAPI:
```
http://y2aa-api.test/swagger.json
```

