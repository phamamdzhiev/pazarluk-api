# Laravel Ads REST API

## 📌 Overview

This project is a **RESTful API** built with **Laravel 12** for a mini advertisements system. It demonstrates clean architecture, proper separation of concerns, authentication, authorization, validation, and REST API best practices.

---

## 🧱 Architecture & Design Decisions

* **Controllers** are kept thin and handle only HTTP concerns
* **Service Layer** contains all business logic
* **Form Requests** handle validation and authorization
* **Policies** handle ownership-based authorization
* **Eloquent Scopes** encapsulate reusable query logic
* **API Resources** transform responses
* **Sanctum** is used for token-based authentication

---

## 🔐 Authentication

* Token-based authentication using **Laravel Sanctum**
* Endpoints:

  * `POST /api/register`
  * `POST /api/login`

Authenticated routes are protected via `auth:sanctum` middleware.

---

## 📢 Ads Management

### Features

* Create ad (authenticated users only)
* Update / delete ad (only owner)
* List ads (only active ads)
* Pagination
* Sorting by price or creation date
* Search by title
* Soft deletes

### Ownership Authorization

Authorization is handled via **Policies**, auto-discovered in Laravel 12.

Only the creator of an ad can update or delete it.

---

## 🧠 Business Logic

All business logic is placed in a dedicated **Service layer**:

```
app/Services/AdService.php
```

This keeps controllers clean and framework-agnostic.

---

## 🔍 Query Scopes

Reusable query logic is extracted into **Eloquent local scopes**:

* `scopeActive()`
---

## 📦 API Resources

API responses are transformed using **Laravel API Resources** to ensure a consistent output format and avoid exposing internal structure.

---

## 🧪 Testing

A basic **Feature Test** is included to ensure route protection and correct HTTP status codes.

Example:

* Guest users cannot create ads (401 Unauthorized)

---

## ⚠ Error Handling & Status Codes

* `401` – Unauthenticated
* `403` – Unauthorized (policy violation)
* `404` – Not Found
* `422` – Validation errors
* `201` – Resource created
* `204` – Resource deleted

---

## 🚀 Setup Instructions

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## 🧩 Laravel Version Notes

* Built with **Laravel 12**
---

## 🏁 Final Notes

This project focuses on **code quality**, **clarity**, and **best practices**, rather than UI or frontend concerns.
