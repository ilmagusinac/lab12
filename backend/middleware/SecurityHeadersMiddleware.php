<?php
/**
 * Lab 12 – SECURITY HEADERS middleware: HTTP headers that tell the browser to be careful.
 *
 * Registered once in index.php with Flight::before('start', ...) – so EVERY response gets the headers,
 * also 401, 403, 404 and 500 answers.
 */
class SecurityHeadersMiddleware
{
    public function before()
    {
        $response = Flight::response();

        /*
         * TODO Task 5.1 – add four headers with $response->header('Name', 'value'):
         *   X-Content-Type-Options: nosniff        do not guess the content type (JSON is never run as HTML/JS)
         *   X-Frame-Options: DENY                  our pages must not be shown inside a frame (click-jacking)
         *   Referrer-Policy: no-referrer           do not send our URLs to other sites
         *   Cache-Control: no-store                API answers contain personal data – do not store them
         */
        $response->header('X-Content-Type-Options', 'nosniff');
        $response->header('X-Frame-Options', 'DENY');
        $response->header('Referrer-Policy', 'no-referrer');
        $response->header('Cache-Control', 'no-store');
    }
}
