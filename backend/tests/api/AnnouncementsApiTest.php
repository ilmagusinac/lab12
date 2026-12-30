<?php

/**
 * Lab 9 – Task 4: three routes, three API tests – REAL HTTP requests against the running API.
 *
 *   php -S localhost:8000 server.php                                  (terminal 1, in the week-09 folder)
 *   vendor/bin/phpunit tests/api/AnnouncementsApiTest.php              (terminal 2, in the backend folder)
 *
 * ApiTestCase gives you request($method, $path, $body, $token) and token('admin') / token('student').
 * The student is lana@campusevents.ba (user 4). A test that creates data deletes it again.
 */
class AnnouncementsApiTest extends ApiTestCase
{
    /** A valid announcement for club 4 (the Debate Club has no pinned announcement). */
    private function announcement($title)
    {
        return ['club_id' => 4, 'title' => $title, 'body' => 'Sent by an API test – without a token it is never saved.', 'is_pinned' => false];
    }

    public function test_the_board_is_public()
    {
        $response = $this->request('GET', '/announcements');

        $this->assertSame(200, $response['status']);
        $this->assertIsArray($response['body']);
        $this->assertNotEmpty($response['body']);
    }

    public function test_creating_an_announcement_needs_a_token()
    {
        $response = $this->request('POST', '/announcements', $this->announcement('API test: no token'));

        $this->assertSame(401, $response['status']);
    }

    public function test_a_student_cannot_pin_an_announcement()
    {
        // Announcement 1 is already pinned – even if the check were missing, nothing would change
        $response = $this->request('PUT', '/announcements/1/pin', ['is_pinned' => true], $this->token('student'));

        $this->assertSame(403, $response['status']);
    }
}
