# Task Manager API (Vanilla PHP + SQLite)

## Features
- CRUD API for managing tasks
- SQLite DB (no external dependency)
- Dockerized
- Optional: filter by status

#Prerequisites
PHP 8.0 or higher (if running locally)

Docker & Docker Compose (if using Docker)

## Run Instructions

#Clone the repo:

git clone <repository-url>



 local run

```bash
php -S localhost:8000 -t public


### Docker

```bash
docker-compose up --build


##Sample API Requests & Responses

#Create a Task (POST /tasks)

Request:

   curl -X POST http://localhost:8000/tasks \
  -H "Content-Type: application/json" \
  -d '{"title": "Test Task", "description": "Something to do"}'

Response (201 Created):

    {
  "id": 1,
  "title": "Test Task",
  "description": "Something to do",
  "status": "pending",
  "created_at": "2025-08-09 15:00:00",
  "updated_at": "2025-08-09 15:00:00"
}

# Get All Tasks (GET /tasks)

Request:

   curl http://localhost:8000/tasks


Response (200 OK):

    [
  {
    "id": 1,
    "title": "Test Task",
    "description": "Something to do",
    "status": "pending",
    "created_at": "2025-08-09 15:00:00",
    "updated_at": "2025-08-09 15:00:00"
  },
  ...
]

# Get Tasks by Status (GET /tasks?status=completed)

Request:

   curl http://localhost:8000/tasks?status=completed


# Get Single Task (GET /tasks/{id})

Request:

   curl http://localhost:8000/tasks/1

#Update a Task (PUT /tasks/{id})

Request:

   curl -X PUT http://localhost:8000/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"title": "Updated Task", "status": "completed"}'

#Delete a Task (DELETE /tasks/{id})
Request:

   curl -X DELETE http://localhost:8000/tasks/1



