<?php
require_once __DIR__ . '/../utils/Logger.php';
require_once __DIR__ . '/../utils/exceptions.php';

/**
 * ERROR HANDLING middleware – catches every exception that was not handled elsewhere.
 * (In Lab 5 this code was a function in index.php – now it is a class of its own, like in the lecture.)
 *
 * Registered once in index.php:  Flight::map('error', [new ErrorMiddleware(), 'handle'])
 *
 *  - HttpException (thrown on purpose)  -> its status code + its message
 *  - anything else (PDOException, bug)  -> 500 + a GENERIC message
 *  - 401/403/500 are written to logs/error.log
 *  - the client NEVER sees stack traces, SQL or file paths
 *
 * Every error answer has the format of Lab 5:   {"status": 404, "error": "Club not found."}
 */
class ErrorMiddleware
{
    public function handle(Throwable $e)
    {
        if ($e instanceof HttpException) {
            $status = $e->get_status();
            $message = $e->getMessage();
            if (in_array($status, [401, 403])) {
                $this->log($status, $message);          // rejected requests
            }
        } else {
            $status = 500;
            $message = 'Something went wrong on the server. Please try again later.';
            // Full details only in OUR log: class, message, file and line
            $this->log($status, sprintf('%s: %s (%s:%d)', get_class($e), $e->getMessage(), basename($e->getFile()), $e->getLine()));
        }

        $this->send_json($status, ['status' => $status, 'error' => $message]);
    }

    /** A URL that matches no route:  {"status": 404, "error": "Endpoint GET /clubs/abc does not exist."} */
    public function not_found()
    {
        $request = Flight::request();
        $message = "Endpoint {$request->method} " . strtok($request->url, '?') . " does not exist.";

        // Lab 7 – Task 5: unknown URLs are written to logs/error.log as well
        $this->log(404, $message);

        $this->send_json(404, ['status' => 404, 'error' => $message]);
    }

    private function log($status, $message)
    {
        $request = Flight::request();
        $user = Flight::has('user') ? Flight::get('user') : null;
        Logger::error(sprintf(
            '%s %s %d user=%s role=%s %s',
            $request->method,
            parse_url($request->url, PHP_URL_PATH),
            $status,
            $user['id'] ?? '-',
            $user['role'] ?? '-',
            $message
        ));
    }

    private function send_json($status, $body)
    {
        Flight::response()
            ->clearBody()
            ->status($status)
            ->header('Content-Type', 'application/json')
            ->write(json_encode($body))
            ->send();
    }
}
