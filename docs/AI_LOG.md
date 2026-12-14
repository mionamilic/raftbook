# AI Usage Log – RaftBook

## Tool Used

ChatGPT (OpenAI)

## Milestone 1 – Frontend Development

### Areas of Assistance

- Explaining HTML, CSS and JavaScript concepts.
- Organizing the SPA structure and navigation.
- Implementing dynamic tour details.
- Explaining event listeners and DOM manipulation.
- Improving responsive design.
- Preparing initial project documentation.

### Problems Encountered

**Problem 1: Tour images did not change**

The tour details page displayed the rafting image for all tours.

**Solution:** Used JavaScript to dynamically change the image class based on the selected tour.

**Problem 2: Book Now button did not work**

The button did not have a click event listener.

**Solution:** Added an event listener and navigation to the login page.

**Problem 3: CSS syntax errors**

Some CSS selectors and braces were missing.

**Solution:** Reviewed and corrected the stylesheet.

**Problem 4: Mobile navigation layout**

Navigation links did not fit correctly on smaller screens.

**Solution:** Adjusted responsive CSS rules.

## Milestone 2 – Database and DAO Layer

### Areas of Assistance

- Designing the relational database.
- Explaining primary and foreign keys.
- Implementing the database connection using PDO.
- Creating a reusable BaseDao class.
- Implementing DAO classes and CRUD methods.
- Explaining prepared SQL statements.
- Organizing database configuration files.

## Milestone 3 – REST API and Swagger

### Areas of Assistance

- Implementing the Service layer.
- Creating REST API endpoints using FlightPHP.
- Explaining HTTP methods and status codes.
- Preparing Swagger documentation.
- Implementing backend input validation.
- Integrating the Open-Meteo weather API.
- Handling external API errors.

### Problems Encountered

**Problem 1: External API failure**

An invalid API hostname was intentionally used to test error handling.

**Solution:** Added connection timeouts, error logging and an appropriate HTTP 503 response. The original API address was restored.

**Problem 2: Weather API returned HTTP 503**

Additional HTTP 503 responses were recorded during development.

**Status:** The external API connection requires further testing.

## Milestone 4 – Authentication and Authorization

### Areas of Assistance

- Implementing user registration and password hashing.
- Generating and validating JWT tokens.
- Creating authentication and authorization middleware.
- Protecting administrative API endpoints.
- Implementing resource ownership checks.
- Connecting frontend login and registration to the backend.
- Managing user sessions and logout.
- Implementing customer and administrator navigation.
- Reviewing backend and frontend code.
- Adding Serbian code comments.
- Improving input validation and error handling.
- Updating Swagger and project documentation.

### Problems Encountered

**Problem 1: Internal backend files were accessible**

Internal PHP files and application logs could be accessed directly through the local server.

**Solution:** Added router.php to restrict access to public API routes.

**Problem 2: Incorrect DAO method in the test file**

The tour test used getAllTours(), which was not defined in the current DAO class.

**Solution:** Replaced it with the inherited getAll() method.

**Problem 3: Composer warnings**

Composer reported missing project metadata and an abandoned Doctrine Annotations package.

**Solution:** Reviewed the warnings and retained the package because the current Swagger documentation uses annotations.

## Verification

Individual features were tested during development. Composer audit reported no known security vulnerability advisories at the time of testing.


## Notes

AI assistance was used for explanations, code suggestions, debugging, documentation and code review.
