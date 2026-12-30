<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../rest/services/AnnouncementService.php';

/**
 * Lab 9 – Tasks 2 and 3: unit tests of AnnouncementService. The DAOs are MOCKS – no database, no server.
 *
 *   vendor/bin/phpunit tests/unit/AnnouncementServiceTest.php          (from the backend folder)
 *
 * setUp() and the two helpers below are finished. Every test follows Arrange – Act – Assert.
 */
class AnnouncementServiceTest extends TestCase
{
    private $dao;
    private $club_dao;
    private $service;

    private $student = ['id' => 2, 'role' => 'student'];
    private $admin = ['id' => 1, 'role' => 'admin'];

    protected function setUp(): void
    {
        $this->dao = $this->createMock(AnnouncementDao::class);
        $this->club_dao = $this->createMock(ClubDao::class);

        // By default the club exists (Task 2.2 needs a club that does NOT exist)
        $this->club_dao->method('get_by_id')->willReturn(['id' => 4, 'name' => 'Debate Club']);

        $this->service = new AnnouncementService($this->dao, $this->club_dao);
    }

    /** A valid announcement as a client sends it. $changes replaces or adds fields. */
    private function valid_announcement($changes = [])
    {
        return array_merge([
            'club_id' => 4,
            'title' => 'Debate on Friday',
            'body' => 'Room B-103 at 18:00, everybody is welcome.',
            'is_pinned' => false
        ], $changes);
    }

    /** Announcement 7 as it is stored in the database: it belongs to Tarik (user 3). */
    private function announcement_of_user_3()
    {
        return ['id' => 7, 'club_id' => 4, 'title' => 'Robot kits', 'body' => 'Twenty new kits are in the lab.',
                'is_pinned' => 0, 'user_id' => 3];
    }

    /* ============ Task 2 – a mock that ANSWERS: ->method('x')->willReturn(...) ============ */

    public function test_a_valid_announcement_is_saved()
    {
        $this->dao->expects($this->once())->method('add')->willReturn(['id' => 7]);
        $this->dao->method('get_by_id')->willReturn(['id' => 7]);

        $announcement = $this->service->add($this->valid_announcement());

        $this->assertSame(7, $announcement['id']);
    }

    public function test_the_club_must_exist()
    {
        $club_dao = $this->createMock(ClubDao::class);
        $club_dao->method('get_by_id')->willReturn(null);
        $service = new AnnouncementService($this->dao, $club_dao);
        $this->dao->expects($this->never())->method('add');

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('does not exist');
        $service->add($this->valid_announcement());
    }

    /* ============ Task 3 – a mock that CHECKS the call: expects(), with(), never() ============ */

    public function test_the_author_is_always_the_logged_in_user()
    {
        $this->dao->expects($this->once())
            ->method('add')
            ->with($this->callback(fn($announcement) => $announcement['user_id'] === 2))
            ->willReturn(['id' => 7]);
        $this->dao->method('get_by_id')->willReturn(['id' => 7]);

        $this->service->add($this->valid_announcement(['user_id' => 1]), $this->student);
    }

    public function test_a_student_cannot_change_someone_elses_announcement()
    {
        $this->dao->method('get_by_id')->willReturn($this->announcement_of_user_3());
        $this->dao->expects($this->never())->method('update');

        $this->expectException(ForbiddenException::class);
        $this->service->update($this->valid_announcement(), 7, $this->student);
    }
}
