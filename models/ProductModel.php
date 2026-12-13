<?php
class ProductModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    private function periodDateCondition(string $period, string $alias = 'v'): string
    {
        return match ($period) {
            'today' => "AND {$alias}.vote_date = CURDATE()",
            'week'  => "AND {$alias}.vote_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)",
            'month' => "AND {$alias}.vote_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)",
            default => '',
        };
    }

    private function reviewDateCondition(string $period, string $alias = 'r'): string
    {
        return match ($period) {
            'today' => "AND DATE({$alias}.created_at) = CURDATE()",
            'week'  => "AND {$alias}.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)",
            'month' => "AND {$alias}.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)",
            default => '',
        };
    }

    // Bảng xếp hạng bài hát (tách rõ avg_rating, vote_count, ranking_score)
    public function getCharts(string $period = 'all', int $genreId = 0, string $keyword = '', int $limit = 50, int $offset = 0): array
    {
        $voteFilter = $this->periodDateCondition($period, 'v');
        $revFilter  = $this->reviewDateCondition($period, 'r');

        $where = "s.deleted_at IS NULL AND s.status = 1 AND a.deleted_at IS NULL AND g.deleted_at IS NULL";
        $params = [];

        if ($genreId > 0) {
            $where .= " AND s.genre_id = :genre_id";
            $params[':genre_id'] = $genreId;
        }
        if ($keyword !== '') {
            $where .= " AND (s.title LIKE :kw OR a.name LIKE :kw OR g.name LIKE :kw)";
            $params[':kw'] = '%' . $keyword . '%';
        }

        $sql = "
            SELECT
                s.id, s.title, s.cover_image, s.release_date, s.description,
                a.id AS artist_id, a.name AS artist_name, a.avatar AS artist_avatar,
                g.id AS genre_id, g.name AS genre_name, g.slug AS genre_slug,
                al.title AS album_title,
                COALESCE(rev.avg_rating, 0) AS avg_rating,
                COALESCE(rev.review_count, 0) AS review_count,
                COALESCE(vt.vote_count, 0) AS vote_count,
                ROUND((COALESCE(rev.avg_rating, 0) * 10) + (COALESCE(vt.vote_count, 0) * 2), 2) AS ranking_score
            FROM songs s
            INNER JOIN artists a ON a.id = s.artist_id
            INNER JOIN genres g ON g.id = s.genre_id
            LEFT JOIN albums al ON al.id = s.album_id AND al.deleted_at IS NULL
            LEFT JOIN (
                SELECT song_id, ROUND(AVG(rating), 1) AS avg_rating, COUNT(*) AS review_count
                FROM reviews r
                WHERE r.deleted_at IS NULL AND r.status = 1 {$revFilter}
                GROUP BY song_id
            ) rev ON rev.song_id = s.id
            LEFT JOIN (
                SELECT song_id, COUNT(*) AS vote_count
                FROM votes v
                WHERE v.deleted_at IS NULL {$voteFilter}
                GROUP BY song_id
            ) vt ON vt.song_id = s.id
            WHERE {$where}
            ORDER BY ranking_score DESC, vote_count DESC, avg_rating DESC, s.id ASC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->conn->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countSearchSongs(int $genreId = 0, string $keyword = ''): int
    {
        $where = "s.deleted_at IS NULL AND s.status = 1 AND a.deleted_at IS NULL AND g.deleted_at IS NULL";
        $params = [];
        if ($genreId > 0) {
            $where .= " AND s.genre_id = :genre_id";
            $params[':genre_id'] = $genreId;
        }
        if ($keyword !== '') {
            $where .= " AND (s.title LIKE :kw OR a.name LIKE :kw OR g.name LIKE :kw)";
            $params[':kw'] = '%' . $keyword . '%';
        }
        $stmt = $this->conn->prepare("
            SELECT COUNT(*)
            FROM songs s
            INNER JOIN artists a ON a.id = s.artist_id
            INNER JOIN genres g ON g.id = s.genre_id
            WHERE {$where}
        ");
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function getLatestSongs(int $limit = 6): array
    {
        $stmt = $this->conn->prepare("
            SELECT
                s.id, s.title, s.cover_image, s.release_date, s.description,
                a.id AS artist_id, a.name AS artist_name,
                g.name AS genre_name,
                COALESCE(ROUND(AVG(CASE WHEN r.deleted_at IS NULL AND r.status = 1 THEN r.rating END), 1), 0) AS avg_rating,
                COUNT(DISTINCT CASE WHEN v.deleted_at IS NULL THEN v.id END) AS vote_count
            FROM songs s
            INNER JOIN artists a ON a.id = s.artist_id AND a.deleted_at IS NULL
            INNER JOIN genres g ON g.id = s.genre_id AND g.deleted_at IS NULL
            LEFT JOIN reviews r ON r.song_id = s.id
            LEFT JOIN votes v ON v.song_id = s.id
            WHERE s.deleted_at IS NULL AND s.status = 1
            GROUP BY s.id
            ORDER BY s.release_date DESC, s.id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getSongById(int $id): ?array
    {
        $stmt = $this->conn->prepare("
            SELECT
                s.*, a.name AS artist_name, a.avatar AS artist_avatar, a.extra_info AS artist_extra,
                g.name AS genre_name, al.title AS album_title,
                COALESCE((SELECT ROUND(AVG(rating), 1) FROM reviews WHERE song_id = s.id AND deleted_at IS NULL AND status = 1), 0) AS avg_rating,
                COALESCE((SELECT COUNT(*) FROM reviews WHERE song_id = s.id AND deleted_at IS NULL AND status = 1), 0) AS review_count,
                COALESCE((SELECT COUNT(*) FROM votes WHERE song_id = s.id AND deleted_at IS NULL), 0) AS vote_count
            FROM songs s
            INNER JOIN artists a ON a.id = s.artist_id AND a.deleted_at IS NULL
            INNER JOIN genres g ON g.id = s.genre_id AND g.deleted_at IS NULL
            LEFT JOIN albums al ON al.id = s.album_id AND al.deleted_at IS NULL
            WHERE s.id = :id AND s.deleted_at IS NULL AND s.status = 1
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function hasVotedToday(int $songId, int $userId): bool
    {
        $stmt = $this->conn->prepare("
            SELECT id FROM votes
            WHERE song_id = :song_id AND user_id = :user_id AND vote_date = CURDATE() AND deleted_at IS NULL
            LIMIT 1
        ");
        $stmt->execute([':song_id' => $songId, ':user_id' => $userId]);
        return (bool)$stmt->fetchColumn();
    }

    public function getVotedSongIdsToday(array $songIds, int $userId): array
    {
        $songIds = array_values(array_unique(array_filter(
            array_map('intval', $songIds),
            static fn(int $songId): bool => $songId > 0
        )));
        if ($userId <= 0 || empty($songIds)) {
            return [];
        }

        $placeholders = [];
        $params = [':user_id' => $userId];
        foreach ($songIds as $index => $songId) {
            $placeholder = ':song_id_' . $index;
            $placeholders[] = $placeholder;
            $params[$placeholder] = $songId;
        }

        $stmt = $this->conn->prepare("
            SELECT song_id
            FROM votes
            WHERE user_id = :user_id
              AND vote_date = CURDATE()
              AND deleted_at IS NULL
              AND song_id IN (" . implode(', ', $placeholders) . ")
        ");
        $stmt->execute($params);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function toggleVoteToday(int $songId, int $userId): string
    {
        $stmt = $this->conn->prepare("
            SELECT id, deleted_at FROM votes
            WHERE song_id = :song_id AND user_id = :user_id AND vote_date = CURDATE()
            LIMIT 1
        ");
        $stmt->execute([':song_id' => $songId, ':user_id' => $userId]);
        $existing = $stmt->fetch();

        if (!$existing) {
            $ins = $this->conn->prepare("INSERT INTO votes (song_id, user_id, vote_date) VALUES (:song_id, :user_id, CURDATE())");
            $ins->execute([':song_id' => $songId, ':user_id' => $userId]);
            return 'voted';
        }

        if ($existing['deleted_at'] === null) {
            // Soft delete vote khi hủy bình chọn
            $upd = $this->conn->prepare("UPDATE votes SET deleted_at = NOW() WHERE id = :id");
            $upd->execute([':id' => $existing['id']]);
            return 'unvoted';
        }

        $upd = $this->conn->prepare("UPDATE votes SET deleted_at = NULL WHERE id = :id");
        $upd->execute([':id' => $existing['id']]);
        return 'voted';
    }

    public function getReviewsBySong(int $songId): array
    {
        $stmt = $this->conn->prepare("
            SELECT r.*, u.username
            FROM reviews r
            INNER JOIN users u ON u.id = r.user_id AND u.deleted_at IS NULL
            WHERE r.song_id = :song_id AND r.deleted_at IS NULL AND r.status = 1
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([':song_id' => $songId]);
        return $stmt->fetchAll();
    }

    public function getUserReviewForSong(int $songId, int $userId): ?array
    {
        $stmt = $this->conn->prepare("
            SELECT * FROM reviews
            WHERE song_id = :song_id AND user_id = :user_id AND deleted_at IS NULL
            LIMIT 1
        ");
        $stmt->execute([':song_id' => $songId, ':user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function saveReview(int $songId, int $userId, int $rating, string $comment): void
    {
        $existing = $this->getUserReviewForSong($songId, $userId);
        if ($existing) {
            $stmt = $this->conn->prepare("
                UPDATE reviews SET rating = :rating, comment = :comment, status = 1
                WHERE id = :id AND user_id = :user_id
            ");
            $stmt->execute([
                ':rating'  => $rating,
                ':comment' => $comment,
                ':id'      => $existing['id'],
                ':user_id' => $userId,
            ]);
            return;
        }

        $stmt = $this->conn->prepare("
            INSERT INTO reviews (song_id, user_id, rating, comment)
            VALUES (:song_id, :user_id, :rating, :comment)
        ");
        $stmt->execute([
            ':song_id' => $songId,
            ':user_id' => $userId,
            ':rating'  => $rating,
            ':comment' => $comment,
        ]);
    }

    // Ca sĩ
    public function getArtists(string $keyword = ''): array
    {
        $sql = "
            SELECT a.*,
                (SELECT COUNT(*) FROM songs s WHERE s.artist_id = a.id AND s.deleted_at IS NULL AND s.status = 1) AS song_count
            FROM artists a
            WHERE a.deleted_at IS NULL AND a.status = 1
        ";
        $params = [];
        if ($keyword !== '') {
            $sql .= " AND a.name LIKE :kw";
            $params[':kw'] = '%' . $keyword . '%';
        }
        $sql .= " ORDER BY a.name ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getArtistById(int $id): ?array
    {
        $stmt = $this->conn->prepare("
            SELECT * FROM artists WHERE id = :id AND deleted_at IS NULL AND status = 1 LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getSongsByArtist(int $artistId): array
    {
        $stmt = $this->conn->prepare("
            SELECT s.*, g.name AS genre_name,
                COALESCE((SELECT ROUND(AVG(rating), 1) FROM reviews WHERE song_id = s.id AND deleted_at IS NULL AND status = 1), 0) AS avg_rating,
                COALESCE((SELECT COUNT(*) FROM votes WHERE song_id = s.id AND deleted_at IS NULL), 0) AS vote_count
            FROM songs s
            INNER JOIN genres g ON g.id = s.genre_id AND g.deleted_at IS NULL
            WHERE s.artist_id = :artist_id AND s.deleted_at IS NULL AND s.status = 1
            ORDER BY s.release_date DESC, s.id DESC
        ");
        $stmt->execute([':artist_id' => $artistId]);
        return $stmt->fetchAll();
    }

    public function getActiveGenres(): array
    {
        return $this->conn->query("SELECT * FROM genres WHERE deleted_at IS NULL AND status = 1 ORDER BY name ASC")->fetchAll();
    }

    public function getActiveAlbums(): array
    {
        return $this->conn->query("
            SELECT al.*, a.name AS artist_name
            FROM albums al
            INNER JOIN artists a ON a.id = al.artist_id
            WHERE al.deleted_at IS NULL AND al.status = 1
            ORDER BY al.title ASC
        ")->fetchAll();
    }

    // Auth
    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email AND deleted_at IS NULL AND status = 1 LIMIT 1");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createUser(string $username, string $email, string $password): int
    {
        $stmt = $this->conn->prepare("
            INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, 'user')
        ");
        $stmt->execute([
            ':u' => $username,
            ':e' => $email,
            ':p' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        return (int)$this->conn->lastInsertId();
    }

    // ================= ADMIN CRUD & SOFT DELETE =================
    private const ADMIN_TABLES = ['songs', 'artists', 'genres', 'albums', 'reviews'];

    public function isValidAdminTable(string $table): bool
    {
        return in_array($table, self::ADMIN_TABLES, true);
    }

    public function getAdminCounts(): array
    {
        return [
            'songs'   => (int)$this->conn->query("SELECT COUNT(*) FROM songs WHERE deleted_at IS NULL")->fetchColumn(),
            'artists' => (int)$this->conn->query("SELECT COUNT(*) FROM artists WHERE deleted_at IS NULL")->fetchColumn(),
            'genres'  => (int)$this->conn->query("SELECT COUNT(*) FROM genres WHERE deleted_at IS NULL")->fetchColumn(),
            'reviews' => (int)$this->conn->query("SELECT COUNT(*) FROM reviews WHERE deleted_at IS NULL")->fetchColumn(),
        ];
    }

    public function getAdminList(string $tab, bool $trash = false): array
    {
        $cond = $trash ? 'IS NOT NULL' : 'IS NULL';
        return match ($tab) {
            'songs' => $this->conn->query("
                SELECT s.*, a.name AS artist_name, g.name AS genre_name, al.title AS album_title
                FROM songs s
                LEFT JOIN artists a ON a.id = s.artist_id
                LEFT JOIN genres g ON g.id = s.genre_id
                LEFT JOIN albums al ON al.id = s.album_id
                WHERE s.deleted_at {$cond}
                ORDER BY s.id DESC
            ")->fetchAll(),
            'artists' => $this->conn->query("SELECT * FROM artists WHERE deleted_at {$cond} ORDER BY id DESC")->fetchAll(),
            'genres'  => $this->conn->query("SELECT * FROM genres WHERE deleted_at {$cond} ORDER BY id DESC")->fetchAll(),
            'albums'  => $this->conn->query("
                SELECT al.*, a.name AS artist_name
                FROM albums al LEFT JOIN artists a ON a.id = al.artist_id
                WHERE al.deleted_at {$cond} ORDER BY al.id DESC
            ")->fetchAll(),
            'reviews' => $this->conn->query("
                SELECT r.*, u.username, s.title AS song_title
                FROM reviews r
                LEFT JOIN users u ON u.id = r.user_id
                LEFT JOIN songs s ON s.id = r.song_id
                WHERE r.deleted_at {$cond}
                ORDER BY r.id DESC
            ")->fetchAll(),
            default => [],
        };
    }

    public function getAdminRecord(string $table, int $id): ?array
    {
        if (!$this->isValidAdminTable($table)) {
            return null;
        }
        $stmt = $this->conn->prepare("SELECT * FROM {$table} WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function saveSong(array $data, int $id = 0): void
    {
        if ($id > 0) {
            $stmt = $this->conn->prepare("
                UPDATE songs SET
                    title = :title, artist_id = :artist_id, genre_id = :genre_id, album_id = :album_id,
                    cover_image = COALESCE(:cover_image, cover_image), release_date = :release_date,
                    lyrics = :lyrics, description = :description, status = :status
                WHERE id = :id
            ");
            $data[':id'] = $id;
            $stmt->execute($data);
            return;
        }
        $stmt = $this->conn->prepare("
            INSERT INTO songs (title, artist_id, genre_id, album_id, cover_image, release_date, lyrics, description, status)
            VALUES (:title, :artist_id, :genre_id, :album_id, :cover_image, :release_date, :lyrics, :description, :status)
        ");
        $stmt->execute($data);
    }

    public function saveArtist(array $data, int $id = 0): void
    {
        if ($id > 0) {
            $stmt = $this->conn->prepare("
                UPDATE artists SET
                    name = :name, avatar = COALESCE(:avatar, avatar), bio = :bio,
                    birth_date = :birth_date, extra_info = :extra_info, status = :status
                WHERE id = :id
            ");
            $data[':id'] = $id;
            $stmt->execute($data);
            return;
        }
        $stmt = $this->conn->prepare("
            INSERT INTO artists (name, avatar, bio, birth_date, extra_info, status)
            VALUES (:name, :avatar, :bio, :birth_date, :extra_info, :status)
        ");
        $stmt->execute($data);
    }

    public function saveGenre(string $name, string $slug, int $status, int $id = 0): void
    {
        if ($id > 0) {
            $stmt = $this->conn->prepare("UPDATE genres SET name = :name, slug = :slug, status = :status WHERE id = :id");
            $stmt->execute([':name' => $name, ':slug' => $slug, ':status' => $status, ':id' => $id]);
            return;
        }
        $stmt = $this->conn->prepare("INSERT INTO genres (name, slug, status) VALUES (:name, :slug, :status)");
        $stmt->execute([':name' => $name, ':slug' => $slug, ':status' => $status]);
    }

    public function saveAlbum(string $title, int $artistId, ?string $releaseDate, int $status, int $id = 0): void
    {
        if ($id > 0) {
            $stmt = $this->conn->prepare("UPDATE albums SET title = :title, artist_id = :artist_id, release_date = :release_date, status = :status WHERE id = :id");
            $stmt->execute([':title' => $title, ':artist_id' => $artistId, ':release_date' => $releaseDate, ':status' => $status, ':id' => $id]);
            return;
        }
        $stmt = $this->conn->prepare("INSERT INTO albums (title, artist_id, release_date, status) VALUES (:title, :artist_id, :release_date, :status)");
        $stmt->execute([':title' => $title, ':artist_id' => $artistId, ':release_date' => $releaseDate, ':status' => $status]);
    }

    public function importDeezerTracks(array $tracks, int $genreId): array
    {
        $genreStmt = $this->conn->prepare("SELECT id FROM genres WHERE id = :id AND deleted_at IS NULL AND status = 1 LIMIT 1");
        $genreStmt->execute([':id' => $genreId]);
        if (!$genreStmt->fetchColumn()) {
            throw new InvalidArgumentException('The selected genre is not available.');
        }

        $result = [
            'songs_added' => 0,
            'songs_skipped' => 0,
            'artists_added' => 0,
            'albums_added' => 0,
        ];
        $this->conn->beginTransaction();

        try {
            foreach ($tracks as $track) {
                $title = trim((string)($track['title'] ?? ''));
                $artistName = trim((string)($track['artist_name'] ?? ''));
                $artistAvatar = trim((string)($track['artist_avatar'] ?? ''));
                $albumTitle = trim((string)($track['album_title'] ?? ''));
                $coverImage = trim((string)($track['cover_image'] ?? ''));
                $releaseDate = $track['release_date'] ?? null;

                if ($title === '' || $artistName === '' || $albumTitle === '' || $artistAvatar === '' || $coverImage === '') {
                    throw new InvalidArgumentException('Imported track data is incomplete.');
                }

                $artistStmt = $this->conn->prepare("
                    SELECT id, avatar FROM artists
                    WHERE name = :name AND deleted_at IS NULL AND status = 1
                    ORDER BY id ASC LIMIT 1
                ");
                $artistStmt->execute([':name' => $artistName]);
                $artist = $artistStmt->fetch();
                if ($artist) {
                    $artistId = (int)$artist['id'];
                    if (empty($artist['avatar'])) {
                        $updateArtist = $this->conn->prepare("UPDATE artists SET avatar = :avatar WHERE id = :id");
                        $updateArtist->execute([':avatar' => $artistAvatar, ':id' => $artistId]);
                    }
                } else {
                    $insertArtist = $this->conn->prepare("
                        INSERT INTO artists (name, avatar, bio, birth_date, extra_info, status)
                        VALUES (:name, :avatar, NULL, NULL, NULL, 1)
                    ");
                    $insertArtist->execute([':name' => $artistName, ':avatar' => $artistAvatar]);
                    $artistId = (int)$this->conn->lastInsertId();
                    $result['artists_added']++;
                }

                $songStmt = $this->conn->prepare("
                    SELECT id, cover_image, deleted_at FROM songs
                    WHERE title = :title AND artist_id = :artist_id
                    ORDER BY id ASC LIMIT 1
                ");
                $songStmt->execute([
                    ':title' => $title,
                    ':artist_id' => $artistId,
                ]);
                $song = $songStmt->fetch();
                if ($song) {
                    if ($song['deleted_at'] === null && empty($song['cover_image'])) {
                        $updateSong = $this->conn->prepare("UPDATE songs SET cover_image = :cover WHERE id = :id");
                        $updateSong->execute([':cover' => $coverImage, ':id' => $song['id']]);
                    }
                    $result['songs_skipped']++;
                    continue;
                }

                $albumStmt = $this->conn->prepare("
                    SELECT id, cover_image FROM albums
                    WHERE title = :title AND artist_id = :artist_id AND deleted_at IS NULL AND status = 1
                    ORDER BY id ASC LIMIT 1
                ");
                $albumStmt->execute([':title' => $albumTitle, ':artist_id' => $artistId]);
                $album = $albumStmt->fetch();
                if ($album) {
                    $albumId = (int)$album['id'];
                    if (empty($album['cover_image'])) {
                        $updateAlbum = $this->conn->prepare("UPDATE albums SET cover_image = :cover WHERE id = :id");
                        $updateAlbum->execute([':cover' => $coverImage, ':id' => $albumId]);
                    }
                } else {
                    $insertAlbum = $this->conn->prepare("
                        INSERT INTO albums (title, artist_id, cover_image, release_date, status)
                        VALUES (:title, :artist_id, :cover, :release_date, 1)
                    ");
                    $insertAlbum->execute([
                        ':title' => $albumTitle,
                        ':artist_id' => $artistId,
                        ':cover' => $coverImage,
                        ':release_date' => $releaseDate,
                    ]);
                    $albumId = (int)$this->conn->lastInsertId();
                    $result['albums_added']++;
                }

                $insertSong = $this->conn->prepare("
                    INSERT INTO songs (title, artist_id, genre_id, album_id, cover_image, release_date, lyrics, description, status)
                    VALUES (:title, :artist_id, :genre_id, :album_id, :cover, :release_date, NULL, NULL, 1)
                ");
                $insertSong->execute([
                    ':title' => $title,
                    ':artist_id' => $artistId,
                    ':genre_id' => $genreId,
                    ':album_id' => $albumId,
                    ':cover' => $coverImage,
                    ':release_date' => $releaseDate,
                ]);
                $result['songs_added']++;
            }

            $this->conn->commit();
            return $result;
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    // XÓA MỀM BẮT BUỘC — Không có bất kỳ DELETE FROM nào trong hệ thống
    private function hasActiveRecord(string $table, int $id): bool
    {
        if (!in_array($table, ['songs', 'albums', 'artists', 'genres'], true)) {
            return false;
        }
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM {$table} WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function softDelete(string $table, int $id): array
    {
        if (!$this->isValidAdminTable($table) || $id <= 0) {
            return ['success' => false, 'message' => 'Loại dữ liệu hoặc ID không hợp lệ.'];
        }

        $record = $this->getAdminRecord($table, $id);
        if (!$record || $record['deleted_at'] !== null) {
            return ['success' => false, 'message' => 'Bản ghi không tồn tại hoặc đã nằm trong thùng rác.'];
        }

        if ($table === 'albums') {
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM songs WHERE album_id = :id AND deleted_at IS NULL");
            $stmt->execute([':id' => $id]);
            if ((int)$stmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'Hãy chuyển các bài hát thuộc album vào thùng rác trước.'];
            }
        } elseif ($table === 'genres') {
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM songs WHERE genre_id = :id AND deleted_at IS NULL");
            $stmt->execute([':id' => $id]);
            if ((int)$stmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'Hãy chuyển các bài hát thuộc thể loại vào thùng rác trước.'];
            }
        } elseif ($table === 'artists') {
            $songStmt = $this->conn->prepare("SELECT COUNT(*) FROM songs WHERE artist_id = :id AND deleted_at IS NULL");
            $songStmt->execute([':id' => $id]);
            $albumStmt = $this->conn->prepare("SELECT COUNT(*) FROM albums WHERE artist_id = :id AND deleted_at IS NULL");
            $albumStmt->execute([':id' => $id]);
            if ((int)$songStmt->fetchColumn() > 0 || (int)$albumStmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'Hãy chuyển các bài hát và album của nghệ sĩ vào thùng rác trước.'];
            }
        }

        $stmt = $this->conn->prepare("UPDATE {$table} SET deleted_at = NOW(), status = 0 WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute([':id' => $id]);
        if ($stmt->rowCount() !== 1) {
            return ['success' => false, 'message' => 'Không thể chuyển bản ghi vào thùng rác.'];
        }
        return ['success' => true, 'message' => 'Đã chuyển bản ghi vào thùng rác.'];
    }

    public function restore(string $table, int $id): array
    {
        if (!$this->isValidAdminTable($table) || $id <= 0) {
            return ['success' => false, 'message' => 'Loại dữ liệu hoặc ID không hợp lệ.'];
        }

        $record = $this->getAdminRecord($table, $id);
        if (!$record || $record['deleted_at'] === null) {
            return ['success' => false, 'message' => 'Bản ghi không tồn tại trong thùng rác.'];
        }

        $missingParents = [];
        if ($table === 'songs') {
            if (!$this->hasActiveRecord('artists', (int)$record['artist_id'])) {
                $missingParents[] = 'ca sĩ';
            }
            if (!$this->hasActiveRecord('genres', (int)$record['genre_id'])) {
                $missingParents[] = 'thể loại';
            }
            if ($record['album_id'] !== null && !$this->hasActiveRecord('albums', (int)$record['album_id'])) {
                $missingParents[] = 'album';
            }
        } elseif ($table === 'albums' && !$this->hasActiveRecord('artists', (int)$record['artist_id'])) {
            $missingParents[] = 'nghệ sĩ';
        } elseif ($table === 'reviews' && !$this->hasActiveRecord('songs', (int)$record['song_id'])) {
            $missingParents[] = 'bài hát';
        }

        if ($missingParents !== []) {
            return [
                'success' => false,
                'message' => 'Hãy khôi phục ' . implode(', ', $missingParents) . ' trước.',
            ];
        }

        $stmt = $this->conn->prepare("UPDATE {$table} SET deleted_at = NULL, status = 1 WHERE id = :id AND deleted_at IS NOT NULL");
        $stmt->execute([':id' => $id]);
        if ($stmt->rowCount() !== 1) {
            return ['success' => false, 'message' => 'Không thể khôi phục bản ghi.'];
        }
        return ['success' => true, 'message' => 'Đã khôi phục bản ghi thành công.'];
    }
}
