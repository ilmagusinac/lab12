<?php
/*
 * Entry point of the REST API (the Presentation Layer – Lab 5).
 * The documentation of the API (OpenAPI / Swagger UI) is in public/v1/docs/ (Lab 6).
 * Authentication with JWT, middleware and logging (Lab 7).
 * Authorization: roles (RoleMiddleware) and ownership (BaseService::check_owner) (Lab 8).
 *
 *   request -> [middleware] -> routes (presentation) -> services (business logic) -> dao (data access) -> MySQL
 */
require __DIR__ . '/vendor/autoload.php';

if (!file_exists(__DIR__ . '/config/config.php')) {
    http_response_code(500);
    exit('Missing backend/config/config.php – copy config.example.php to config.php and set your values.');
}

require_once __DIR__ . '/rest/services/CategoryService.php';
require_once __DIR__ . '/rest/services/ClubService.php';
require_once __DIR__ . '/rest/services/EventService.php';
require_once __DIR__ . '/rest/services/RegistrationService.php';
require_once __DIR__ . '/rest/services/ReviewService.php';
require_once __DIR__ . '/rest/services/UserService.php';
require_once __DIR__ . '/rest/services/AnnouncementService.php';
require_once __DIR__ . '/rest/services/AuthService.php';
require_once __DIR__ . '/rest/services/DashboardService.php';      // Lab 10: statistics for the frontend dashboard

require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/middleware/RequestLogMiddleware.php';
require_once __DIR__ . '/middleware/ErrorMiddleware.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/middleware/SecurityHeadersMiddleware.php';   // Lab 12
require_once __DIR__ . '/utils/Roles.php';

/*
 * Register every service ONCE. Flight creates the object the first time it is used,
 * and every route then calls it like this:  Flight::club_service()->get_all()
 */
Flight::register('club_service', 'ClubService');
Flight::register('registration_service', 'RegistrationService');
Flight::register('review_service', 'ReviewService');
Flight::register('user_service', 'UserService');
Flight::register('category_service', 'CategoryService');
Flight::register('event_service', 'EventService');
Flight::register('announcement_service', 'AnnouncementService');
Flight::register('auth_service', 'AuthService');
Flight::register('dashboard_service', 'DashboardService');

/* ---------- Global middleware ---------- */

// 1. Request logging: every request -> logs/info.log
$request_logger = new RequestLogMiddleware();
Flight::before('start', function () use ($request_logger) {
    $request_logger->before();
});

// 2. Security headers on every response (Lab 12)
// TODO Task 5.2 – create a SecurityHeadersMiddleware and call its before() in Flight::before('start', ...)
//                exactly like the request logger above
$security_headers = new SecurityHeadersMiddleware();
Flight::before('start', function () use ($security_headers) {
    $security_headers->before();
});

// 3. Error handling: every unhandled exception -> JSON response (+ logs/error.log)
//    {"status": 404, "error": "Club not found."}  – the format from Lab 5
$error_handler = new ErrorMiddleware();
Flight::map('error', [$error_handler, 'handle']);
Flight::map('notFound', [$error_handler, 'not_found']);

/* ---------- Public routes (no token needed) ---------- */

Flight::route('GET /', function () {
    Flight::json(['app' => 'CampusEvents API', 'message' => 'The backend is running.', 'docs' => 'public/v1/docs/']);
});
require_once __DIR__ . '/rest/routes/AuthRoutes.php';

// The announcements board can be READ without logging in – writing needs a token (Lab 7),
// who may change which announcement is decided by roles and ownership (Lab 8)
require_once __DIR__ . '/rest/routes/AnnouncementRoutes.php';

/* ---------- Protected routes ----------
 * AuthMiddleware runs before EVERY route in this group: written once, impossible to forget.
 * Admin-only routes additionally have  ->addMiddleware(new RoleMiddleware([Roles::ADMIN]))  (Lab 8).
 * Group middleware runs BEFORE route middleware: 401 always comes before 403.
 */
Flight::group('', function () {
    // Authorization VERSION 1 of the lecture – the role checked by hand inside the route (do not copy)
    require_once __DIR__ . '/rest/routes/RoleDemoRoutesv1.php';

    require_once __DIR__ . '/rest/routes/ClubRoutes.php';
    require_once __DIR__ . '/rest/routes/CategoryRoutes.php';
    require_once __DIR__ . '/rest/routes/EventRoutes.php';
    require_once __DIR__ . '/rest/routes/RegistrationRoutes.php';
    require_once __DIR__ . '/rest/routes/ReviewRoutes.php';
    require_once __DIR__ . '/rest/routes/UserRoutes.php';
    require_once __DIR__ . '/rest/routes/DashboardRoutes.php';      // Lab 10: GET /dashboard for the frontend
}, [new AuthMiddleware()]);

Flight::start();
