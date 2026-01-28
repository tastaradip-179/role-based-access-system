# RBAC Task Planner

A Role-Based Access Control (RBAC) Task & Calendar Management system built with **Laravel** (Backend API) and **Vue 3** (Frontend).

---

## 🚀 Features

* User authentication
* Role-based access control (Admin, Employee, Customer)
* Task management (CRUD)
* Calendar events
* Dashboard with statistics
* Responsive UI using Tailwind CSS

---

## 🛠 Tech Stack

### Backend

* Laravel 10
* REST API
* MySQL
* Laravel Sanctum (Token Auth)

### Frontend

* Vue 3 (Composition API)
* Vue Router
* Axios
* Tailwind CSS

---

## 🔐 Roles & Permissions

| Role     | Permissions                    |
| -------- | ------------------------------ |
| Admin    | Manage all tasks & events      |
| Employee | View and update assigned tasks |
| Customer | View customer-specific data    |

---

## 📂 API Endpoints

### Authentication

```
POST /api/login
POST /api/logout
GET  /api/user
```

### Tasks

```
GET    /api/tasks
POST   /api/tasks
PUT    /api/tasks/{id}
DELETE /api/tasks/{id}   (Admin only)
```

### Calendar

```
GET /api/calendar/events
```

---

## 🖥 Frontend Pages

* `/` – Overview & statistics
* `/tasks` – Task management
* `/calendar` – Calendar events
* `/customer` – Customer-specific view

---

## ⚙️ Installation

### Backend Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Frontend Setup

```bash
npm install
npm run dev
```

---

## 🔄 Authentication Flow

1. User logs in
2. API returns access token
3. Token stored in localStorage
4. Axios sends token via Authorization header

---

## ⚠️ Error Handling

* 401 → Unauthorized
* 403 → Forbidden
* 500 → Internal Server Error (logged in Laravel)

---

## 📸 UI Styling

* Tailwind CSS
* Responsive grid layouts
* Role-based conditional rendering

---

## 🏁 Conclusion

This project demonstrates:

* Secure RBAC implementation
* Clean API architecture
* Modern Vue 3 frontend
* Scalable structure

---

## 👤 Author

**Tasnim Tarannoom**
