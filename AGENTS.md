# RaftBook – Development Guidelines

## Project Overview

RaftBook is a web application for exploring and booking rafting, hiking, and canyoning adventures.

The application uses HTML, CSS, JavaScript, PHP, FlightPHP, and MySQL.

## Project Organization

- `frontend/` – HTML, CSS, JavaScript and assets.
- `backend/routes/` – REST API endpoints.
- `backend/services/` – business logic and input validation.
- `backend/dao/` – database access and CRUD operations.
- `backend/middleware/` – authentication and authorization.
- `backend/config/` – application configuration.
- `backend/docs/` – Swagger documentation.
- `backend/logs/` – application logs.
- `database/` – SQL database schema.
- `docs/` – project documentation.

## Development Guidelines

- Keep the code simple, clear and understandable.
- Use meaningful variable and function names.
- Write code comments in Serbian.
- Keep the user interface and documentation in English.
- Maintain the existing design and responsive layout.
- Avoid unnecessary code duplication.
- Separate database access, business logic and API routes.
- Test changes before committing them.

## Security Guidelines

- Never commit passwords, JWT secrets or private configuration files.
- Use prepared SQL statements.
- Validate user input on the backend.
- Hash passwords before storing them.
- Never expose password hashes in API responses.
- Protect private endpoints using JWT authentication.
- Check user roles and resource ownership.
- Do not expose internal server errors.
- Keep Swagger documentation consistent with the API.

## AI Assistance Guidelines

AI tools may be used to explain concepts, suggest code, identify errors and improve code organization.

All generated code must be reviewed, understood and tested before submission.

Significant AI assistance and errors encountered during development must be documented in `docs/AI_LOG.md`.

## Git Guidelines

- Use a separate branch for each milestone.
- Write clear and descriptive commit messages.
- Review changes before committing.
- Create a pull request for milestone review.
- Do not merge pull requests before approval.

## Development Status

### Milestone 1

Static SPA frontend, responsive design and initial project structure.

### Milestone 2

MySQL database, entity relationships and DAO layer.

### Milestone 3

Service layer, REST API, Swagger documentation and external weather API integration.

### Milestone 4

User registration, JWT authentication, role-based authorization, protected API endpoints and frontend integration.

Final testing and milestone requirement verification are in progress.