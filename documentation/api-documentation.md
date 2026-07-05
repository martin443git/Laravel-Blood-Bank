# Smart Blood Inventory & Temperature Monitoring API

## Authentication

### Login
- POST /api/login
- Body:
  ```json
  {
    "email": "admin@medico.test",
    "password": "password123"
  }
  ```
- Response: returns a Sanctum bearer token and user profile.

### Logout
- POST /api/logout
- Requires Authorization: Bearer <token>

## Core Resources

### Blood Banks
- GET /api/blood-banks
- POST /api/blood-banks
- GET /api/blood-banks/{id}
- PUT /api/blood-banks/{id}
- DELETE /api/blood-banks/{id}

### Refrigerators
- GET /api/refrigerators
- POST /api/refrigerators
- GET /api/refrigerators/{id}
- PUT /api/refrigerators/{id}
- DELETE /api/refrigerators/{id}

### Blood Bags
- GET /api/blood-bags?blood_group=O%2B&status=available
- POST /api/blood-bags
- GET /api/blood-bags/{id}
- PUT /api/blood-bags/{id}
- DELETE /api/blood-bags/{id}

### Temperature Logs
- GET /api/temperature-logs?refrigerator_id=1
- POST /api/temperature-logs

### Dashboard
- GET /api/dashboard

### Alerts
- GET /api/alerts
- POST /api/alerts/{refrigerator}

## Notes
- The system uses Laravel Sanctum token authentication.
- Dashboard metrics include total blood bags, stock by blood group, critical alerts, average temperature, and expired bag counts.
- Temperature alerts are enqueued through a queued job and stored in the alert history table.
