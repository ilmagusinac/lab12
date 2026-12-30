<?php
require_once __DIR__ . '/BaseDao.php';

class AnnouncementDao extends BaseDao
{
    /** Announcement columns + the name of the club + the name of the author (Lab 8). */
    private const SELECT = "SELECT a.*, cl.name AS club_name, CONCAT(u.first_name, ' ', u.last_name) AS author
                            FROM announcements a
                            JOIN clubs cl ON cl.id = a.club_id
                            LEFT JOIN users u ON u.id = a.user_id";

    public function __construct()
    {
        // id and created_at are filled in by the database; user_id = the author (Lab 8)
        parent::__construct('announcements', ['club_id', 'title', 'body', 'is_pinned', 'user_id']);
    }

    /** Pinned announcements first, then the newest. */
    public function get_all()
    {
        return $this->query(self::SELECT . " ORDER BY a.is_pinned DESC, a.created_at DESC, a.id DESC");
    }

    public function get_by_id($id)
    {
        return $this->query_unique(self::SELECT . " WHERE a.id = :id", ['id' => $id]);
    }

    public function get_by_club($club_id)
    {
        return $this->query(
            self::SELECT . " WHERE a.club_id = :club_id ORDER BY a.is_pinned DESC, a.created_at DESC, a.id DESC",
            ['club_id' => $club_id]
        );
    }

    /*
     * Lab 8 – Task 5.1 – the announcements written by one user, the newest first.
     *   Same SELECT as above + WHERE a.user_id = :user_id  (a prepared statement, like get_by_club()).
     */
    public function get_by_user($user_id)
    {
        return $this->query(
            self::SELECT . " WHERE a.user_id = :user_id ORDER BY a.created_at DESC, a.id DESC",
            ['user_id' => $user_id]
        );
    }

    public function get_latest($limit = 5)
    {
        return $this->query(self::SELECT . " ORDER BY a.created_at DESC, a.id DESC LIMIT " . (int) $limit);
    }
}
