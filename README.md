# TaskTrackr

A lightweight full-stack task manager: HTML/CSS/JS front end + PHP backend storing tasks as JSON.

## Run locally
```
php -S localhost:8000
```
Then open http://localhost:8000 in a browser.

## Endpoints (api/tasks.php)
- `GET  ?action=list` — list all tasks
- `POST ?action=add`  — add a task, body: `{ "title": "..." }`
- `POST ?action=done`  — mark a task done, body: `{ "id": N }`
