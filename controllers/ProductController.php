<?php
class ProductController
{
    public $modelProduct;

    public function __construct()
    {
        $this->modelProduct = new ProductModel();
    }

    public function Home(): void
    {
        $pageTitle = 'Sóng Âm — Bảng xếp hạng & Đánh giá Âm nhạc Việt Nam';
        $activeNav = 'home';
        $latestSongs = $this->modelProduct->getLatestSongs(6);
        $topChartsAll = $this->modelProduct->getCharts('all', 0, '', 10, 0);
        $topChartsToday = $this->modelProduct->getCharts('today', 0, '', 10, 0);
        $genres = $this->modelProduct->getActiveGenres();
        require_once './views/trangchu.php';
    }

    public function Charts(): void
    {
        $pageTitle = 'Bảng xếp hạng Âm nhạc — Sóng Âm';
        $activeNav = 'charts';
        $period = in_array($_GET['period'] ?? 'all', ['today', 'week', 'month', 'all'], true)
            ? ($_GET['period'] ?? 'all')
            : 'all';
        $genreId = max(0, (int)($_GET['genre_id'] ?? 0));
        $keyword = trim($_GET['q'] ?? '');

        $perPage = 20;
        $total = $this->modelProduct->countSearchSongs($genreId, $keyword);
        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
        $offset = ($page - 1) * $perPage;
        $charts = $this->modelProduct->getCharts($period, $genreId, $keyword, $perPage, $offset);
        $votedSongIds = [];
        if (isLoggedIn()) {
            $votedSongIds = array_fill_keys(
                $this->modelProduct->getVotedSongIdsToday(
                    array_column($charts, 'id'),
                    (int)currentUser()['id']
                ),
                true
            );
        }
        $genres = $this->modelProduct->getActiveGenres();
        require_once './views/charts.php';
    }

    public function SongDetail(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $song = $this->modelProduct->getSongById($id);
        if (!$song) {
            setFlash('error', 'Bài hát không tồn tại hoặc đã bị ẩn.');
            redirect('charts');
        }

        $pageTitle = $song['title'] . ' — Sóng Âm';
        $activeNav = 'charts';
        $reviews = $this->modelProduct->getReviewsBySong($id);
        $userReview = isLoggedIn() ? $this->modelProduct->getUserReviewForSong($id, (int)currentUser()['id']) : null;
        $votedToday = isLoggedIn() ? $this->modelProduct->hasVotedToday($id, (int)currentUser()['id']) : false;

        require_once './views/song_detail.php';
    }

    public function Vote(): void
    {
        if (!isLoggedIn()) {
            setFlash('error', 'Vui lòng đăng nhập để bình chọn bài hát.');
            redirect('login');
        }
        $songId = (int)($_POST['song_id'] ?? $_GET['song_id'] ?? 0);
        $song = $this->modelProduct->getSongById($songId);
        if (!$song) {
            setFlash('error', 'Không thể bình chọn bài hát không tồn tại hoặc đã xóa.');
            redirect('charts');
        }

        $result = $this->modelProduct->toggleVoteToday($songId, (int)currentUser()['id']);
        setFlash('success', $result === 'voted' ? 'Đã bình chọn cho bài hát hôm nay!' : 'Đã hủy bình chọn hôm nay.');

        $back = $_POST['redirect'] ?? 'song-detail&id=' . $songId;
        redirect($back);
    }

    public function SaveReview(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('charts');
        }
        if (!isLoggedIn()) {
            setFlash('error', 'Vui lòng đăng nhập để gửi đánh giá.');
            redirect('login');
        }

        $songId = (int)($_POST['song_id'] ?? 0);
        $song = $this->modelProduct->getSongById($songId);
        if (!$song) {
            setFlash('error', 'Không thể đánh giá bài hát không tồn tại hoặc đã xóa.');
            redirect('charts');
        }

        $rating = (int)($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');

        if ($rating < 1 || $rating > 10) {
            setFlash('error', 'Điểm đánh giá phải từ 1 đến 10.');
            redirect('song-detail&id=' . $songId);
        }
        if (mb_strlen($comment) < 3) {
            setFlash('error', 'Nhận xét phải có ít nhất 3 ký tự.');
            redirect('song-detail&id=' . $songId);
        }

        $this->modelProduct->saveReview($songId, (int)currentUser()['id'], $rating, $comment);
        setFlash('success', 'Đã lưu đánh giá của bạn.');
        redirect('song-detail&id=' . $songId);
    }

    public function Artists(): void
    {
        $pageTitle = 'Danh sách Ca sĩ — Sóng Âm';
        $activeNav = 'artists';
        $keyword = trim($_GET['q'] ?? '');
        $artists = $this->modelProduct->getArtists($keyword);
        require_once './views/artists.php';
    }

    public function ArtistDetail(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $artist = $this->modelProduct->getArtistById($id);
        if (!$artist) {
            setFlash('error', 'Ca sĩ không tồn tại hoặc đã bị ẩn.');
            redirect('artists');
        }
        $pageTitle = $artist['name'] . ' — Sóng Âm';
        $activeNav = 'artists';
        $songs = $this->modelProduct->getSongsByArtist($id);
        require_once './views/artist_detail.php';
    }

    public function Search(): void
    {
        $pageTitle = 'Tìm kiếm Âm nhạc — Sóng Âm';
        $activeNav = 'search';
        $keyword = trim($_GET['q'] ?? '');
        $genreId = max(0, (int)($_GET['genre_id'] ?? 0));
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 6;
        $total = $this->modelProduct->countSearchSongs($genreId, $keyword);
        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $songs = $this->modelProduct->getCharts('all', $genreId, $keyword, $perPage, $offset);
        $genres = $this->modelProduct->getActiveGenres();
        require_once './views/search.php';
    }

    public function Login(): void
    {
        if (isLoggedIn()) {
            redirect(isAdmin() ? 'admin' : '/');
        }
        $pageTitle = 'Đăng nhập — Sóng Âm';
        $authMode = 'login';
        $loginEmail = $_SESSION['login_prefill_email'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $loginEmail = $email;
            $user = $this->modelProduct->findUserByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                unset($_SESSION['login_prefill_email']);
                $_SESSION['user'] = [
                    'id'       => (int)$user['id'],
                    'username' => $user['username'],
                    'email'    => $user['email'],
                    'role'     => $user['role'],
                ];
                setFlash('success', 'Đăng nhập thành công. Xin chào ' . $user['username'] . '!');
                redirect($user['role'] === 'admin' ? 'admin' : '/');
            }
            $_SESSION['login_prefill_email'] = $email;
            setFlash('error', 'Email hoặc mật khẩu không chính xác.');
        }

        require_once './views/auth.php';
    }

    public function Register(): void
    {
        if (isLoggedIn()) {
            redirect('/');
        }
        $pageTitle = 'Đăng ký tài khoản — Sóng Âm';
        $authMode = 'register';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['password_confirm'] ?? '';

            if (mb_strlen($username) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
                setFlash('error', 'Vui lòng nhập tên (>=2 ký tự), email hợp lệ và mật khẩu >= 6 ký tự.');
            } elseif ($password !== $confirm) {
                setFlash('error', 'Mật khẩu xác nhận không khớp.');
            } elseif ($this->modelProduct->findUserByEmail($email)) {
                setFlash('error', 'Email này đã được đăng ký.');
            } else {
                $this->modelProduct->createUser($username, $email, $password);
                $_SESSION['login_prefill_email'] = $email;
                setFlash('success', 'Đăng ký thành công! Vui lòng đăng nhập bằng tài khoản vừa tạo.');
                redirect('login');
            }
        }

        require_once './views/auth.php';
    }

    public function Logout(): void
    {
        unset($_SESSION['user']);
        setFlash('success', 'Bạn đã đăng xuất.');
        redirect('/');
    }

    private function requireAdmin(): void
    {
        if (!isAdmin()) {
            setFlash('error', 'Bạn cần quyền Quản trị viên để truy cập khu vực này.');
            redirect('login');
        }
    }

    public function Admin(): void
    {
        $this->requireAdmin();
        $pageTitle = 'Quản trị hệ thống — Sóng Âm';
        $tab = in_array($_GET['tab'] ?? 'songs', ['songs', 'artists', 'genres', 'albums', 'reviews'], true)
            ? ($_GET['tab'] ?? 'songs')
            : 'songs';
        $trash = isset($_GET['trash']) && $_GET['trash'] === '1';
        $editId = (int)($_GET['edit'] ?? 0);

        $counts = $this->modelProduct->getAdminCounts();
        $rows = $this->modelProduct->getAdminList($tab, $trash);
        $editRow = ($editId > 0 && !$trash) ? $this->modelProduct->getAdminRecord($tab, $editId) : null;

        $artists = $this->modelProduct->getArtists();
        $genres = $this->modelProduct->getActiveGenres();
        $albums = $this->modelProduct->getActiveAlbums();
        $_SESSION['admin_import_token'] ??= bin2hex(random_bytes(32));
        $importToken = $_SESSION['admin_import_token'];

        require_once './views/admin.php';
    }

    private function isDeezerImageUrl(?string $url): bool
    {
        if ($url === null || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $parts = parse_url($url);
        return is_array($parts)
            && ($parts['scheme'] ?? '') === 'https'
            && in_array($parts['host'] ?? '', [
                'cdn-images.dzcdn.net',
                'cdns-images.dzcdn.net',
                'e-cdns-images.dzcdn.net',
            ], true);
    }

    public function AdminImport(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin');
        }

        $token = (string)($_POST['csrf_token'] ?? '');
        if (empty($_SESSION['admin_import_token']) || !hash_equals($_SESSION['admin_import_token'], $token)) {
            setFlash('error', 'Phiên nhập dữ liệu không hợp lệ. Vui lòng tải lại trang.');
            redirect('admin');
        }
        unset($_SESSION['admin_import_token']);

        $query = trim($_POST['query'] ?? '');
        $genreId = (int)($_POST['genre_id'] ?? 0);
        $maxResults = (int)($_POST['max_results'] ?? 10);
        $activeGenreIds = array_map(
            static fn(array $genre): int => (int)$genre['id'],
            $this->modelProduct->getActiveGenres()
        );
        if (
            $query === ''
            || mb_strlen($query) > 100
            || $maxResults < 1
            || $maxResults > 10
            || !in_array($genreId, $activeGenreIds, true)
        ) {
            setFlash('error', 'Từ khóa, số lượng hoặc thể loại không hợp lệ.');
            redirect('admin');
        }

        $url = 'https://api.deezer.com/search/track?' . http_build_query([
            'q' => $query,
            'limit' => 20,
        ]);
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 15,
                'follow_location' => 0,
                'max_redirects' => 0,
                'ignore_errors' => true,
                'header' => "Accept: application/json\r\nUser-Agent: SongAm/1.0\r\n",
            ],
        ]);

        $http_response_header = [];
        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            if (!(error_reporting() & $severity)) {
                return false;
            }
            throw new ErrorException($message, 0, $severity, $file, $line);
        });
        try {
            $apiResponse = file_get_contents($url, false, $context);
        } catch (ErrorException $e) {
            error_log('Deezer import request failed: ' . $e->getMessage());
            setFlash('error', 'Không thể kết nối dịch vụ dữ liệu âm nhạc. Vui lòng thử lại sau.');
            redirect('admin');
        } finally {
            restore_error_handler();
        }

        if (!is_string($apiResponse) || !preg_match('/\s200\s/', $http_response_header[0] ?? '')) {
            error_log('Deezer import returned an unsuccessful HTTP response.');
            setFlash('error', 'Dịch vụ dữ liệu âm nhạc không trả về kết quả hợp lệ.');
            redirect('admin');
        }

        try {
            $payload = json_decode($apiResponse, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            error_log('Deezer import returned invalid JSON: ' . $e->getMessage());
            setFlash('error', 'Không đọc được dữ liệu từ dịch vụ âm nhạc.');
            redirect('admin');
        }
        if (!is_array($payload) || !empty($payload['error']) || !is_array($payload['data'] ?? null)) {
            setFlash('error', 'Dịch vụ âm nhạc không có kết quả phù hợp với từ khóa.');
            redirect('admin');
        }

        $tracks = [];
        foreach ($payload['data'] as $track) {
            if (!is_array($track)) {
                continue;
            }
            $artist = is_array($track['artist'] ?? null) ? $track['artist'] : [];
            $album = is_array($track['album'] ?? null) ? $track['album'] : [];
            $title = trim(is_string($track['title'] ?? null) ? $track['title'] : '');
            $artistName = trim(is_string($artist['name'] ?? null) ? $artist['name'] : '');
            $albumTitle = trim(is_string($album['title'] ?? null) ? $album['title'] : '');
            $artistAvatar = $artist['picture_big'] ?? $artist['picture_medium'] ?? null;
            $coverImage = $album['cover_big'] ?? $album['cover_medium'] ?? null;

            if (
                $title === ''
                || $artistName === ''
                || $albumTitle === ''
                || !$this->isDeezerImageUrl(is_string($artistAvatar) ? $artistAvatar : null)
                || !$this->isDeezerImageUrl(is_string($coverImage) ? $coverImage : null)
            ) {
                continue;
            }

            $releaseDate = $album['release_date'] ?? null;
            if (
                !is_string($releaseDate)
                || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $releaseDate, $dateParts)
                || !checkdate((int)$dateParts[2], (int)$dateParts[3], (int)$dateParts[1])
            ) {
                $releaseDate = null;
            }

            $tracks[] = [
                'title' => $title,
                'artist_name' => $artistName,
                'artist_avatar' => $artistAvatar,
                'album_title' => $albumTitle,
                'cover_image' => $coverImage,
                'release_date' => $releaseDate,
            ];
            if (count($tracks) >= $maxResults) {
                break;
            }
        }

        if ($tracks === []) {
            setFlash('error', 'Không tìm thấy bài hát có đủ thông tin ảnh bìa và nghệ sĩ để nhập.');
            redirect('admin');
        }

        try {
            $result = $this->modelProduct->importDeezerTracks($tracks, $genreId);
        } catch (PDOException $e) {
            error_log('Deezer import database write failed: ' . $e->getMessage());
            setFlash('error', 'Không thể lưu dữ liệu nhập vào cơ sở dữ liệu.');
            redirect('admin');
        }

        setFlash(
            'success',
            'Đã thêm ' . $result['songs_added'] . ' bài hát, '
            . $result['artists_added'] . ' nghệ sĩ và ' . $result['albums_added']
            . ' album; bỏ qua ' . $result['songs_skipped'] . ' bài hát đã có.'
        );
        redirect('admin');
    }

    public function AdminSave(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin');
        }

        $tab = $_POST['tab'] ?? 'songs';
        $id = max(0, (int)($_POST['id'] ?? 0));
        $status = (int)($_POST['status'] ?? 1) === 1 ? 1 : 0;

        if ($tab === 'songs') {
            $title = trim($_POST['title'] ?? '');
            $artistId = (int)($_POST['artist_id'] ?? 0);
            $genreId = (int)($_POST['genre_id'] ?? 0);
            $albumId = (int)($_POST['album_id'] ?? 0) ?: null;
            $releaseDate = trim($_POST['release_date'] ?? '') ?: null;
            $lyrics = trim($_POST['lyrics'] ?? '') ?: null;
            $description = trim($_POST['description'] ?? '') ?: null;

            if ($title === '' || $artistId <= 0 || $genreId <= 0) {
                setFlash('error', 'Tên bài hát, ca sĩ và thể loại là bắt buộc.');
                redirect('admin&tab=songs');
            }

            $uploadedCover = !empty($_FILES['cover_file']['tmp_name'])
                ? uploadFile($_FILES['cover_file'], 'uploads/imgproduct/')
                : null;
            $coverInput = trim($_POST['cover_image_url'] ?? '') ?: null;
            $coverImage = $uploadedCover ?? $coverInput;

            $this->modelProduct->saveSong([
                ':title'        => $title,
                ':artist_id'    => $artistId,
                ':genre_id'     => $genreId,
                ':album_id'     => $albumId,
                ':cover_image'  => $coverImage,
                ':release_date' => $releaseDate,
                ':lyrics'       => $lyrics,
                ':description'  => $description,
                ':status'       => $status,
            ], $id);
            setFlash('success', $id > 0 ? 'Đã cập nhật bài hát.' : 'Đã thêm bài hát mới.');
        } elseif ($tab === 'artists') {
            $name = trim($_POST['name'] ?? '');
            if ($name === '') {
                setFlash('error', 'Tên ca sĩ không được để trống.');
                redirect('admin&tab=artists');
            }
            $uploadedAvatar = !empty($_FILES['avatar_file']['tmp_name'])
                ? uploadFile($_FILES['avatar_file'], 'uploads/imgproduct/')
                : null;
            $avatarUrl = trim($_POST['avatar_url'] ?? '') ?: null;

            $this->modelProduct->saveArtist([
                ':name'       => $name,
                ':avatar'     => $uploadedAvatar ?? $avatarUrl,
                ':bio'        => trim($_POST['bio'] ?? '') ?: null,
                ':birth_date' => trim($_POST['birth_date'] ?? '') ?: null,
                ':extra_info' => trim($_POST['extra_info'] ?? '') ?: null,
                ':status'     => $status,
            ], $id);
            setFlash('success', $id > 0 ? 'Đã cập nhật ca sĩ.' : 'Đã thêm ca sĩ mới.');
        } elseif ($tab === 'genres') {
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');
            if ($slug === '' && $name !== '') {
                $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name));
            }
            if ($name === '' || $slug === '') {
                setFlash('error', 'Tên thể loại và slug không được để trống.');
                redirect('admin&tab=genres');
            }
            $this->modelProduct->saveGenre($name, trim($slug, '-'), $status, $id);
            setFlash('success', $id > 0 ? 'Đã cập nhật thể loại.' : 'Đã thêm thể loại.');
        } elseif ($tab === 'albums') {
            $title = trim($_POST['title'] ?? '');
            $artistId = (int)($_POST['artist_id'] ?? 0);
            $releaseDate = trim($_POST['release_date'] ?? '') ?: null;
            if ($title === '' || $artistId <= 0) {
                setFlash('error', 'Tên album và ca sĩ là bắt buộc.');
                redirect('admin&tab=albums');
            }
            $this->modelProduct->saveAlbum($title, $artistId, $releaseDate, $status, $id);
            setFlash('success', $id > 0 ? 'Đã cập nhật album.' : 'Đã thêm album.');
        }

        redirect('admin&tab=' . $tab);
    }

    public function AdminSoftDelete(): void
    {
        $this->requireAdmin();
        $tab = $_POST['tab'] ?? $_GET['tab'] ?? '';
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if (!$this->modelProduct->isValidAdminTable($tab)) {
            setFlash('error', 'Loại dữ liệu không hợp lệ.');
            redirect('admin');
        }

        $result = $this->modelProduct->softDelete($tab, $id);
        setFlash($result['success'] ? 'success' : 'error', $result['message']);
        redirect('admin&tab=' . $tab . ($result['success'] ? '&trash=1' : ''));
    }

    public function AdminRestore(): void
    {
        $this->requireAdmin();
        $tab = $_POST['tab'] ?? $_GET['tab'] ?? '';
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if (!$this->modelProduct->isValidAdminTable($tab)) {
            setFlash('error', 'Loại dữ liệu không hợp lệ.');
            redirect('admin');
        }

        $result = $this->modelProduct->restore($tab, $id);
        setFlash($result['success'] ? 'success' : 'error', $result['message']);
        redirect('admin&tab=' . $tab . ($result['success'] ? '' : '&trash=1'));
    }
}
