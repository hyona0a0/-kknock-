<?php
// /var/www/html/board/index.php
require_once 'db.php';

// 비로그인 사용자는 로그인 창으로 튕겨냄
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 1. 핵심 제어 파라미터 셋팅
$board_type = $_GET['board'] ?? 'free'; // 기본은 자유게시판(free), 선택 시 기술게시판(tech)
$sort = $_GET['sort'] ?? 'desc';        // 정렬: 기본 최신순(desc), 선택 시 오래된순(asc)
$search_type = $_GET['search_type'] ?? 'title'; // 검색종류: title(제목), content(내용), user(유저 검색)
$keyword = trim($_GET['keyword'] ?? '');

try {
    // 2. 동적 다이내믹 SQL 빌드 (JOIN을 통해 작성자 닉네임을 한 번에 결합)
    $sql = "SELECT p.*, u.nickname, u.username FROM posts p 
            JOIN users u ON p.user_id = u.id 
            WHERE p.board_type = ?";
    
    $params = [$board_type];

    // 💡 통합 검색 쿼리 확장 분기
    if ($keyword !== '') {
        if ($search_type === 'title') {
            $sql .= " AND p.title LIKE ?";
            $params[] = "%$keyword%";
        } elseif ($search_type === 'content') {
            $sql .= " AND p.content LIKE ?";
            $params[] = "%$keyword%";
        } elseif ($search_type === 'user') {
            // 유저 검색 기능 (아이디 또는 닉네임 타겟팅)
            $sql .= " AND (u.username LIKE ? OR u.nickname LIKE ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }
    }

    // 💡 최신순 vs 오래된순 동적 정렬 맵핑
    if ($sort === 'asc') {
        $sql .= " ORDER BY p.id ASC";
    } else {
        $sql .= " ORDER BY p.id DESC";
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total_posts = count($posts);

} catch (PDOException $e) {
    die("리스트 조회 오류: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>통합 멀티 게시판 시스템</title>
    <style>
        body { font-family: sans-serif; margin: 30px; background-color: #f8fafc; }
        .header-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; background: white; padding: 15px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .tabs { margin-bottom: 20px; }
        .tab-btn { padding: 10px 20px; font-weight: bold; border-radius: 4px; text-decoration: none; margin-right: 5px; display: inline-block; }
        .tab-active { background: #2563eb; color: white; }
        .tab-inactive { background: #e2e8f0; color: #334155; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 6px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        th, td { border: 1px solid #e2e8f0; padding: 12px; text-align: left; }
        th { background-color: #f1f5f9; }
        .btn { padding: 8px 14px; background: #2563eb; color: white; text-decoration: none; border-radius: 4px; font-size: 9.5pt; font-weight: bold; }
        .btn-logout { background: #ef4444; }
        .controls { display: flex; justify-content: space-between; margin-bottom: 15px; align-items: center; }
    </style>
</head>
<body>

    <div class="header-bar">
        <div>🔒 <strong><?= htmlspecialchars($_SESSION['nickname']) ?></strong>(<?= htmlspecialchars($_SESSION['username']) ?>)님 환영합니다!</div>
        <a href="logout.php" class="btn btn-logout">로그아웃</a>
    </div>

    <div class="tabs">
        <a href="index.php?board=free" class="tab-btn <?= $board_type==='free'?'tab-active':'tab-inactive' ?>">자유게시판</a>
        <a href="index.php?board=tech" class="tab-btn <?= $board_type==='tech'?'tab-active':'tab-inactive' ?>">기술게시판</a>
    </div>

    <div class="controls">
        <div>
            <a href="write.php?board=<?= $board_type ?>" class="btn">✏️ 새 게시글 작성</a>
        </div>
        
        <div>
            <select onchange="location.href=this.value;">
                <option value="index.php?board=<?= $board_type ?>&sort=desc&search_type=<?= $search_type ?>&keyword=<?= urlencode($keyword) ?>" <?= $sort==='desc'?'selected':'' ?>>최신순 정렬</option>
                <option value="index.php?board=<?= $board_type ?>&sort=asc&search_type=<?= $search_type ?>&keyword=<?= urlencode($keyword) ?>" <?= $sort==='asc'?'selected':'' ?>>오래된순 정렬</option>
            </select>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 8%;">번호</th>
                <th>제목</th>
                <th style="width: 15%;">작성자(검색용)</th>
                <th style="width: 10%;">파일</th>
                <th style="width: 20%;">작성일</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($posts)): ?>
                <tr><td colspan="5" style="text-align: center; color: #64748b;">등록된 게시글이 존재하지 않습니다.</td></tr>
            <?php else: ?>
                <?php $i = 0; foreach ($posts as $post): 
                    $display_num = ($sort === 'desc') ? ($total_posts - $i) : ($i + 1);
                ?>
                    <tr>
                        <td><?= $display_num ?></td>
                        <td>
                            <a href="view.php?id=<?= $post['id'] ?>&board=<?= $board_type ?>" style="text-decoration:none; color:#1e293b; font-weight:500;">
                                <?= htmlspecialchars($post['title']) ?>
                            </a>
                        </td>
                        <td><strong><?= htmlspecialchars($post['nickname']) ?></strong><br><small style="color:#94a3b8;">(<?= htmlspecialchars($post['username']) ?>)</small></td>
                        <td><?= $post['file_org_name'] ? '💾' : '-' ?></td>
                        <td><small style="color:#64748b;"><?= $post['reg_date'] ?></small></td>
                    </tr>
                <?php $i++; endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top:20px; text-align:center;">
        <form action="index.php" method="GET">
            <input type="hidden" name="board" value="<?= $board_type ?>">
            <input type="hidden" name="sort" value="<?= $sort ?>">
            <select name="search_type" style="padding:6px; border-radius:4px;">
                <option value="title" <?= $search_type==='title'?'selected':'' ?>>글제목</option>
                <option value="content" <?= $search_type==='content'?'selected':'' ?>>글내용</option>
                <option value="user" <?= $search_type==='user'?'selected':'' ?>>유저(ID/닉네임)</option>
            </select>
            <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" style="padding:5px; width:200px; border:1px solid #cbd5e1; border-radius:4px;" placeholder="검색어를 입력하세요.">
            <button type="submit" style="padding:6px 12px; background:#475569; color:white; border:none; border-radius:4px; cursor:pointer;">검색</button>
            <?php if($keyword !== ''): ?>
                <a href="index.php?board=<?= $board_type ?>" style="font-size:10pt; margin-left:5px; color:#ef4444;">[검색초기화]</a>
            <?php endif; ?>
        </form>
    </div>

</body>
</html>