<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../rest/services/EventService.php';

/**
 * Unit tests of EventService – four DAOs are MOCKS.  (finished – Lab 9, Task 6)
 *
 * DO NOT CHANGE THIS FILE. If a test here is red, the bug is in rest/services/EventService.php.
 */
class EventServiceTest extends TestCase
{
    private $event_dao;
    private $club_dao;
    private $category_dao;
    private $registration_dao;
    private $service;

    protected function setUp(): void
    {
        $this->event_dao = $this->createMock(EventDao::class);
        $this->club_dao = $this->createMock(ClubDao::class);
        $this->category_dao = $this->createMock(CategoryDao::class);
        $this->registration_dao = $this->createMock(RegistrationDao::class);

        $this->club_dao->method('get_by_id')->willReturn(['id' => 2]);
        $this->category_dao->method('get_by_id')->willReturn(['id' => 2]);
        $this->event_dao->method('get_by_title_and_start')->willReturn(null);   // no duplicate

        $this->service = new EventService($this->event_dao, $this->club_dao, $this->category_dao, $this->registration_dao);
    }

    private function valid_event($changes = [])
    {
        return array_merge([
            'title' => 'Test Driven Workshop', 'club_id' => 2, 'category_id' => 2, 'location' => 'FENS Lab 1',
            'starts_at' => date('Y-m-d H:i:s', strtotime('+10 days')), 'capacity' => 25
        ], $changes);
    }

    public function test_a_new_event_gets_all_seats_free()
    {
        $this->event_dao->expects($this->once())
            ->method('add')
            ->with($this->callback(fn($event) => $event['available_seats'] === 25))   // the client sent 1000
            ->willReturn(['id' => 99]);
        $this->event_dao->method('get_by_id')->willReturn(['id' => 99]);

        $this->service->add($this->valid_event(['available_seats' => 1000]));
    }

    public function test_a_new_event_must_start_in_the_future()
    {
        $this->event_dao->expects($this->never())->method('add');

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('must be in the future');
        $this->service->add($this->valid_event(['starts_at' => date('Y-m-d H:i:s', strtotime('-1 day'))]));
    }

    public function test_the_capacity_cannot_be_lower_than_the_taken_seats()
    {
        $this->event_dao->method('get_by_id')->willReturn(['id' => 5]);
        $this->registration_dao->method('count_taken_by_event')->willReturn(10);
        $this->event_dao->expects($this->never())->method('update');

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('capacity cannot be lower');
        $this->service->update($this->valid_event(['capacity' => 5]), 5);
    }

    public function test_free_seats_are_the_capacity_minus_the_taken_seats()
    {
        $this->event_dao->method('get_by_id')->willReturn(['id' => 5]);
        $this->registration_dao->method('count_taken_by_event')->willReturn(4);
        $this->event_dao->expects($this->once())
            ->method('update')
            ->with($this->callback(fn($event) => $event['available_seats'] === 16), 5);

        $this->service->update($this->valid_event(['capacity' => 20]), 5);
    }

    public function test_an_event_with_one_registration_cannot_be_deleted()
    {
        $this->event_dao->method('get_by_id')->willReturn(['id' => 5]);
        $this->registration_dao->method('count_taken_by_event')->willReturn(1);
        $this->event_dao->expects($this->never())->method('delete');

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('cannot be deleted');
        $this->service->delete(5);
    }

    public function test_an_event_without_registrations_can_be_deleted()
    {
        $this->event_dao->method('get_by_id')->willReturn(['id' => 5]);
        $this->registration_dao->method('count_taken_by_event')->willReturn(0);
        $this->event_dao->expects($this->once())->method('delete')->with(5);

        $this->service->delete(5);
    }
}
