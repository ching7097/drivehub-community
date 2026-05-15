<?php

declare(strict_types=1);

/**
 * Massive realistic demo data for DriveHub (Flippa / traffic-demo grade).
 *
 * Usage (from project root):
 *   php database/scripts/seed_massive_demo.php
 *   php database/scripts/seed_massive_demo.php --posts=1500 --comments=12000
 *
 * Re-run: removes previous @massseed.local users (CASCADE posts/comments/votes) then re-seeds.
 * After import: php cron/hot_posts.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only.');
}

$root = dirname(__DIR__, 2);
require $root . '/includes/bootstrap.php';

$opts = getopt('', ['posts::', 'comments::', 'views::', 'help']);
if (isset($opts['help'])) {
    fwrite(STDOUT, "Options: --posts=1500 (500-5000) --comments=12000 (3000+) --views=320000\n");
    exit(0);
}

$postTarget = isset($opts['posts']) ? max(500, min(5000, (int) $opts['posts'])) : 1500;
$commentTarget = isset($opts['comments']) ? max(3000, (int) $opts['comments']) : 12000;
$viewTarget = isset($opts['views']) ? max(20000, (int) $opts['views']) : 320000;

$pdo = db();
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

fwrite(STDOUT, "DriveHub massive seed: posts={$postTarget}, comments≈{$commentTarget}, views≈{$viewTarget}\n");

$now = time();

$pdo->exec("DELETE FROM users WHERE email LIKE '%@massseed.local'");

$demoHash = password_hash('demo123seed', PASSWORD_DEFAULT);
$userIds = [];
$userStmt = $pdo->prepare(
    'INSERT INTO users (email, password_hash, nickname, reputation, is_admin, created_at)
     VALUES (?,?,?,?,0,?)'
);

$nickBases = [
    '한강라이더', '댓살', '오일마니아', 'EV전도사', '중고차매의눈', '블박수집가', '브레이크덕후',
    '캠핑카꿈나무', '국산지킴이', '수입차입문', '타이어갈이', '보험클레임', '딜러피하기',
    '전기충전러', '겨울주행족', '고속도로요정', '주차찍찍이', '밈중독자', '딜쟁이', '정비견적킹',
    '대리만족러', '스포츠카꿈', '패밀리카아빠', '첫차신입', '10년차베테랑', '오너저널',
    '비교분석', '팩트체크', '현장목격', '사고없는날', '대리점탈출', 'DIY마스터', '냉각수감시',
    '하이브리드중립', '디젤향수', 'LPG전향', '주행거리강박', '연비스닌', '스포일러애호가',
];

for ($i = 0; $i < 100; $i++) {
    $email = sprintf('massseed%03d@massseed.local', $i + 1);
    $nick = $nickBases[$i % count($nickBases)] . sprintf('%02d', (int) ($i / count($nickBases)) + 1);
    $rep = random_int(12, 9800);
    $uAgeDays = random_int(40, 820);
    $uCreated = date('Y-m-d H:i:s', $now - $uAgeDays * 86400 - random_int(0, 120000));
    $userStmt->execute([$email, $demoHash, $nick, $rep, $uCreated]);
    $userIds[] = (int) $pdo->lastInsertId();
}

$cats = $pdo->query('SELECT id, slug, name FROM categories ORDER BY id ASC')->fetchAll(PDO::FETCH_ASSOC);
if (!$cats) {
    fwrite(STDERR, "No categories found. Import database/schema.sql first.\n");
    exit(1);
}

$brands = ['현대', '기아', '제네시스', 'BMW', '벤츠', '아우디', '테슬라', '폭스바겐', 'KGM', '렉서스', '토요타', '혼다', '닛산', '볼보', '포르쉐', '랜드로버', '지프', '쉐보레', 'GMC', '포드'];

$titleOpen = [
    '솔직히 ', '지금 ', '긴급 ', '아무도 안 알려준 ', '커뮤니티 결론: ', '현장에서 본 ', '댓글로 정리한 ',
    '겨울철 ', '장거리 ', '중고 ', '신차 ', '블박 ', '보험 ', '충전 ', '브레이크 ', '타이어 ',
];
$titleMid = [
    '쏘렌토', '그랜저', '아이오닉', 'EV6', '테슬라 모델Y', '5시리즈', 'E클래스', 'G80', '팰리세이드',
    '카니발', '투싼', '스포티지', '싼타페', 'GV70', '아틀라스', '아이오닉5N', '모델3', 'EQE',
    'X5', 'GLE', 'XC60', '아반떼', 'K8', 'SM6', '렉스턴', '무쏘 EV', '레이', '캐스퍼',
];
$titleClose = [
    ' 비교 요약', ' 오너 베스트 댓글', ' 실사용 후기 (장문)', ' 지금 핫한 이슈', ' 팩트만 모음',
    ' 딜러 vs 독립', ' 정비 견적 비교', ' 사고 나면 이렇게 됨', ' 연비·전비 체감', ' 겨울천 주의점',
    ' 중고 매물 함정', ' 블박 각도 추천', ' 보험료 폭탄 피하기', ' 댓글 100개 요약', ' 밈으로 보는 현실',
    ' EV 충전 속도', ' 브레이크 소음', ' 떨림 원인', ' 타이어 교체 시기', ' 장거리 운전 팁',
];

$shortChaosTitles = [
    'Tesla winter range log — heater on vs range-first driving',
    'BMW parking scrape — body shop quotes + dashcam stills',
    'G80 curb rash — refinish vs new wheel cost breakdown',
    'Used car walkthrough — VIN mismatch we almost missed',
    'Dashcam clip shifted the adjuster’s read — timeline',
    'EV charging queue — what worked at crowded sites',
    'Mercedes AAS invoice — line items owners should verify',
    'Genesis G80 vs 5 Series — 36-month total cost snapshot',
    '테슬라 겨울 전비 — 히터 세팅별 체감 표',
    'BMW 오너 모임 — 주차 스크래치 수리 견적 비교',
    '블박으로 보험 처리 바뀐 케이스 — 증거 체크리스트',
    'EV 급속 대기열 — 현장 사진과 대기 시간 기록',
    '중고차 딜러 레드플래그 — 서류·진단 플로우',
    '배기 튜닝 첫 주 — 소음 측정과 이웃 고지',
    '제네시스 vs 독일 세단 — 장기 유지비 스프레드시트',
    '딜링 실패 피하기 — 견적·옵션 확인 포인트',
    '연비 인증샷 — 같은 루트 재측정 챌린지',
    '보험사 통화 녹취 — 핵심 문장만 타임스탬프',
    '테슬라 슈퍼차저 대기 — 예약/현장 순번 비교',
    '중고 EV SOH — 이 수치면 가격 조정 타당?',
    'BMW vs G80 주차장 스크래치 — 수리 전후',
    '블박 각도 때문에 과실 비율이 바뀐 사례',
    '하이패스 누락 처리 — 고의/실수 구분 가이드',
    '정비 견적 3곳 — 같은 부품 다른 단가',
    '캠핑카 개조 — 등록·단속 기준 정리',
    '수입차 부품 리드타임 — 대체 경로 공유',
    '국산 EV vs 테슬라 — 충전 속도 실측 비교',
    '딜러 “정상” vs 독립 “점검 필요” — 판정 비교',
    '중고 급매 문자 패턴 — 차단 리스트 업데이트',
    '전비 겨울 인증샷 — 히터 풀/ECO 나눠 올리기',
    '스포츠 모드 연비 — 짧은 구간 A/B 테스트',
    '렉카 비용 영수증 — 항목별 질문 리스트',
    '고속도로 끼어들기 클립 — 교훈만 모은 모음',
    '타이어 사이즈 업 — 소음·승차감 체감 노트',
    '냉각수 누유 — 딜러 설명 vs 독립 진단',
    '디젤 vs EV 정책 — 운전자 관점 체크리스트',
    '블박 4K vs 1080p — 번호판 가독성 샘플',
    '대리점 vs 브로커 중고 — 함정 회피 체크',
    'EV 화재 뉴스 — 데이터로 본 리스크 프레이밍',
    '딜러 칩튜닝 — 보증 조항 실제 사례',
    '보험료 인상 40% — 할인 플랜 재점검 스레드',
    '제네시스 vs 독3사 — 디자인·AS 만족도 설문',
    '카니발 vs 팰리 — 패밀리카 공간·연비 비교',
    '모델Y vs EV6 — 충전·내장·보증 한 장 표',
    '아우디 콰트로 — 겨울 주행 체감 vs 스펙',
    '포르쉐 오너 — 연비 농담 금지 스레드(우스개)',
    'LPG 전환 후기 — 토크·연료비 장기 그래프',
];

$chaosPremade = [
    'BMW 5시리즈 vs 제네시스 G80 — 3년 유지비 스냅샷',
    '테슬라 급속 대기 — 줄 관리·에티켓 베스트 프랙티스',
    'BMW 오일 누유 — 딜러 진단 vs 독립 샵 사진 비교',
    '제네시스 vs BMW 딜러 경험 — 지역별 체크리스트',
    '현대 vs 기아 패밀리 SUV — 공간·연비·딜 비교',
    '테슬라 급속 큐 — 영상 각도별 과실/에티켓 사례 모음',
    '블박 턴인 시나리오 — 누가 먼저였는지 프레임별 정리',
    '고속도로 끼어들기 — 최악 클립과 방어운전 팁',
    '수입차 정비비 — 영수증 기반 평균대',
    '국산 디젤 vs EV — 출퇴근 패턴별 총비용',
    '딜러 “정상” vs 독립 “점검 필요” — 판정 문서 예시',
    '중고차 사기 의심 — 증거 포인트와 신고 플로우',
    '보험사 통화 녹취 — 결론만 빠르게 읽는 법',
    '연비 인증샷 vs 실주행 — 같은 루트 재측정',
    '전비 겨울철 — 히터 세팅별 로그 템플릿',
    '배기 튜닝 — 아파트 주차장 소음 측정 공유',
    '스포츠 모드 체감 — 가속/연비 A/B',
    '렉카 비용 — 영수증 항목별 질문 리스트',
    'EV 충전 대기 — 예약앱·현장 순번·양보 문화',
    '프리미엄 세단 옵션 — 잔존가에 미치는 영향',
    '캠핑카 개조 — 합법 체크리스트와 사진',
    '타이어 사이즈 업 — 승인/불승인 케이스 모음',
    '브레이크 패드 교체 주기 — 소음 vs 마모 기준',
    '냉각수 누수 — “증발” 설명 검증 사례',
    '블박 4K vs 1080p — 번호판 가독성 샘플',
    '대리점 vs 브로커 중고 — 계약 전 확인서',
    '전기차 보조금 — 지역 조건 정리표',
    '수입 SUV 고장 — 부품 리드타임 일지',
    '하이브리드 연비 — 반례 데이터 스레드',
    '차박 장비 — 전력·안전 체크리스트',
    '고속도로 1차로 정속 — 규정·체감 정리',
    '블박 원본 공개 범위 — 편집 시 주의점',
    '딜러 칩튜닝 — 보증 조항 실제 사례',
    '보험료 인상 — 할인·특약 재점검',
    '중고 EV SOH — 가격 협상에 쓰는 기준선',
    '제네시스 vs 독일 3사 — 장기 AS 만족도',
    '캐스퍼 vs 레이 — 도심 주차·주행 비교',
    '카니발 vs 팰리 — 패밀리카 공간·연비',
    '모델Y vs EV6 — 충전·주행거리·내장',
    'BMW 오일 누유 — 조기 발견 사진 타임라인',
    '벤츠 정비 견적 — 동일 부품 다른 단가',
    '아우디 콰트로 — 겨울 주행 체감',
    '포르쉐 오너 썰 — 연비 농담 모음(가벼운)',
    '지프 오프로드 — 입문 코스와 장비',
    'LPG 전환 후기 — 토크·연료비 그래프',
    '디젤 규제 vs 실주행 — 오너 관점 정리',
    '블박 각도 — 코팅/유리와 번호판 가독성',
    '뺑소니 의심 움직임 — 신고 준비물',
    '대리운전 사고 — 보험 처리 순서',
    '렌트카 휠 스크래치 — 과실 산정 참고',
    '중고차 압류 조회 — 필수 스텝',
    '딜러서비스 vs 온라인 타이어 — 가격·편의',
    'EV 화재 뉴스 — 통계로 본 맥락',
    '충전 커넥터 표준 — 오너가 알면 좋은 것들',
    '하이패스 누락 — 실수 대응 체크리스트',
    '블박 마이크 — 음성 품질과 증거력',
    '스포일러와 연비 — 짧은 구간 측정',
    '캠핑카 주차 단속 — 규정 메모',
    '중고차 급매 문자 — 패턴 아카이브',
    '보험사 추천 정비소 — 실제 견적 비교',
    '전기차 동절기 — 히터 풀가동 전비 로그',
    '수입차 부품 대기 — 환불·대체 경로',
    '국산 하이브리드 vs 수입 PHEV — 유지비',
    '딜러 응대 품질 — 지역별 체감(건설적)',
    '블박 메타데이터 — 날짜 검증 팁',
    '고속도로 차선 변경 — 벌점·영상 예시',
    '튜닝 합법 범위 — 소음 기준 링크 모음',
    'EV 급속 80% — 배터리 케어 오너 룰',
    '중고차 계약 특약 — 위험 문구 리스트',
    '보험료 할인 플랜 — 실제 절감 사례',
    '딜러 보증 연장 — 필요 여부 체크리스트',
    '블박 야간 화질 — LED 번쩍임 대응',
    '차선 이탈 경고 — 오작동 사례와 대응',
    '스포츠카 출퇴근 — 인체공학·연비 노트',
    '캠핑카 높이 제한 — 실측 사진',
    '중고차 사기 유형 2026 — 업데이트',
    '보험처리 중 뺑소니 — CCTV 없을 때',
    'EV 집밥 vs 아파트 충전 — 설치 체크',
    '수입차 정비 독립 — 부품 정품 확인',
    '국산 스포츠 모드 — 연비 트레이드오프',
    '블박 업로드 전 편집 — 법적 주의',
    '딜러 트레이드인 — 시세 검증 링크',
    '고속도로 꼬리물기 — 블박 제보 절차',
    '튜닝 러버 스트레치 — 소음 관리 팁',
    'EV 완속 설치 — 아파트 협의 문서 템플릿',
    '중고차 엔진음 녹음 — 상태 판별 가이드',
    '보험사 치료비 지연 — 통화 스크립트',
    '블박 챌린지 — 안전운전 클립만',
    '스포츠카 vs 패밀리카 — 2대 가정 현실',
    '캠핑카 전기 — 인버터 용량 계산',
    '중고차 계약 후 하자 — 특약 대응',
    '보험료 비교 사이트 — 광고 vs 실견적',
    'EV OTA — 출력 변화 소문 팩트체크',
    '딜러 대출 금리 — 견적 비교 표',
    '블박 360 — 설치 각도 팁',
    '고속도로 졸음쉼터 — 주차 팁(분쟁 없이)',
    '튜닝 헤드라이트 — 눈부심 예방',
    '국산 SUV 고속 안정성 — 체감 vs 데이터',
    '수입차 리콜 — 알림 놓친 경우 대응',
    '중고차 사진 vs 실차 — 확인 포인트',
    '보험사 합의금 — 참고 사례 범위',
    'EV 홈충전 — 공용전기 윤리 가이드',
    '블박 음성 — 증거로 쓰일 때 주의',
    '딜러 강매 액세서리 — 정중한 거절 멘트',
    '고속도로 버스전용 — 블박 제보 예시',
    '스포츠 모드 연비 — 의미 있게 측정하기',
    '캠핑카 취등록 — 서류 체크리스트',
    '중고차 VIN — 외제차 필드 가이드',
    '보험사 앱 사진 — 통과 잘 되는 각도',
    'EV 급속 대기열 — 양보·로테이션 문화',
];

$commentBodies = [
    '저도 같은 증상인데 딜러는 정상이라더라고요. 독립으로 가니 바로 잡혔어요.',
    '사진/영상 없으면 판단 어렵습니다. 주행거리랑 옵션만 알려주세요.',
    '이건 의견이 갈릴 수 있는데요. 저는 다른 선택이었고 이유는…',
    '댓글 보고 결정했습니다. 감사합니다.',
    '중고는 무조건 진단기록부 + 블박 원본 확인이 답입니다.',
    'EV는 집밥 충전이 체감이 제일 큽니다. 급속만 쓰면 스트레스.',
    '보험사에서 이렇게 나온다는 게 말이 됨?',
    '밈인 줄 알았는데 현실이 더 웃김 ㅋㅋㅋ',
    '전 동의. 근데 예외는 스포츠 모드 켰을 때만.',
    '댓글 수 보고 들어왔는데 볼 만하네요.',
    '이거 공감. 특히 겨울철에 체감 큼.',
    '저는 3년 타봤는데 결론은 이거 하나입니다.',
    '링크나 근거 좀… 감정만 있으면 설득 안 됨.',
    '오늘 고속에서 봤는데 진짜 위험했음.',
    '정비 견적 3곳 받아보세요. 차이 미쳤습니다.',
    '이건 말이 안 되는데? 영상 각도 다시 봐라.',
    'ㅋㅋㅋ 브랜드 감정만 있네. 데이터는?',
    '나도 당했음. 딜러 말 믿지 마셈.',
    '보험사 상담원 태도 실화냐',
    '전비 인증샷 올리면 비교 댓글이 길어지던데 참고됐어요.',
    '블박 없으면 호구임. 이건 팩트.',
    '튜닝한 놈이 소음 민원 당한 썰 있음?',
    '중고차 사기꾼 특: 급매·현금만·야간거래',
];

$contentTpl = "<p>%s</p><p>%s</p><p>커뮤니티 의견 환영합니다. 사진·주행거리·지역 알려주시면 더 정확히 답합니다.</p>";

$longStoryTpl = '<p><strong>상황 요약</strong> %s</p>'
    . '<p>첫날엔 “이 정도면 괜찮지” 했다가, 이틀째부터 댓글 보고 멘탈 나갔습니다. 딜러는 “정상 범위”, 독립은 “지금 당장 교체”라서 더 헷갈립니다.</p>'
    . '<p><strong>영수증/견적</strong> A사 %d만 / B사 %d만 / C사 %d만 (부가세 별도라고 함).</p>'
    . '<p><strong>블박/사진</strong> 각도 때문에 번호판이 흐릿합니다. 원본은 NAS에 백업.</p>'
    . '<p><strong>질문</strong> 이 상태로 한 달 더 밀면 호구임? 아님 과잉 반응임?</p>'
    . '<p><em>추가)</em> 글 올린 지 며칠 지나서 일부 수정했습니다. 댓글에서 지적된 부분 반영.</p>';

$insPost = $pdo->prepare(
    'INSERT INTO posts (user_id, category_id, title, slug, content, image_path, vehicle_brand, is_anonymous,
        view_count, comment_count, like_count, dislike_count, hot_score, last_activity_at, status, created_at)
     VALUES (?,?,?,?,?,?,?,?,0,0,0,0,0,?, \'published\', ?)'
);

$postIds = [];

for ($n = 0; $n < $postTarget; $n++) {
    $uid = $userIds[array_rand($userIds)];
    $cat = $cats[array_rand($cats)];
    $cid = (int) $cat['id'];
    $slugCat = (string) $cat['slug'];

    if (random_int(0, 100) < 34) {
        $title = $shortChaosTitles[array_rand($shortChaosTitles)];
        if (random_int(0, 100) < 22) {
            $title .= ' #' . random_int(101, 999);
        }
    } elseif (random_int(0, 100) < 72) {
        $title = $chaosPremade[array_rand($chaosPremade)];
        if (random_int(0, 100) < 18) {
            $title .= ' #' . random_int(101, 999);
        }
    } else {
        $title = $titleOpen[array_rand($titleOpen)]
            . $titleMid[array_rand($titleMid)]
            . $titleClose[array_rand($titleClose)];
        if (random_int(0, 1) === 1) {
            $title .= ' [' . random_int(2023, 2026) . ']';
        }
    }

    $slug = 'mass-' . bin2hex(random_bytes(5));
    $p1 = '주제: ' . $title . ' — 실사용/정비/딜/보험까지 커뮤니티에서 자주 나오는 질문을 한 글에 모았습니다.';
    $p2 = '운행 환경(출퇴근/고속/캠핑), 지역, 연식, 주행거리에 따라 체감이 크게 달라질 수 있습니다.';
    if (random_int(0, 100) < 22) {
        $content = sprintf(
            $longStoryTpl,
            $p1,
            random_int(48, 180),
            random_int(35, 160),
            random_int(60, 220)
        );
    } else {
        $content = sprintf($contentTpl, $p1, $p2);
    }
    $brand = random_int(0, 100) < 68 ? $brands[array_rand($brands)] : null;
    $roll = random_int(1, 100);
    if ($roll <= 10) {
        $ageHours = random_int(320 * 24, 720 * 24);
    } elseif ($roll <= 28) {
        $ageHours = random_int(45 * 24, 300 * 24);
    } elseif ($roll <= 62) {
        $ageHours = random_int(4 * 24, 44 * 24);
    } else {
        $ageHours = random_int(1, 4 * 24);
    }
    $created = date('Y-m-d H:i:s', $now - $ageHours * 3600 - random_int(0, 7200));
    $lastAct = date('Y-m-d H:i:s', $now - random_int(0, min($ageHours, 120) * 3600));

    $img = null;
    if (random_int(0, 100) < 88) {
        $img = 'https://picsum.photos/seed/' . rawurlencode(bin2hex(random_bytes(5))) . '/720/405';
    } elseif ($slugCat === 'car-accidents-dashcam' && random_int(0, 100) < 78) {
        $img = 'https://picsum.photos/seed/dash' . random_int(1, 99999) . '/720/405';
    }

    $insPost->execute([
        $uid,
        $cid,
        $title,
        $slug,
        $content,
        $img,
        $brand,
        random_int(0, 100) < 9 ? 1 : 0,
        $lastAct,
        $created,
    ]);
    $postIds[] = (int) $pdo->lastInsertId();
}

fwrite(STDOUT, "Inserted " . count($postIds) . " posts.\n");

$idListEarly = implode(',', array_map('intval', $postIds));
if ($idListEarly !== '') {
    $pdo->exec(
        "UPDATE posts SET updated_at = DATE_ADD(created_at, INTERVAL (MOD(id, 900) + 4) HOUR)
         WHERE id IN ({$idListEarly}) AND MOD(id, 3) = 0"
    );
}

$insComment = $pdo->prepare(
    'INSERT INTO comments (post_id, user_id, parent_id, content, is_anonymous, depth, status, created_at)
     VALUES (?,?,?,?,?,?,?,?)'
);

$commentsInserted = 0;
$hotPool = [];
$stPParent = $pdo->prepare('SELECT id, depth FROM comments WHERE post_id = ? ORDER BY id DESC LIMIT 28');
for ($i = 0; $i < min(400, count($postIds)); $i++) {
    $hotPool[] = $postIds[array_rand($postIds)];
}

while ($commentsInserted < $commentTarget) {
    $pick = random_int(0, 100) < 35
        ? $hotPool[array_rand($hotPool)]
        : $postIds[array_rand($postIds)];
    $uid = $userIds[array_rand($userIds)];
    $body = $commentBodies[array_rand($commentBodies)];
    if (random_int(0, 100) < 15) {
        $body .= ' ' . $commentBodies[array_rand($commentBodies)];
    }
    $parent = null;
    $depth = 0;
    if (random_int(0, 100) < 38) {
        $stPParent->execute([$pick]);
        $parents = $stPParent->fetchAll(PDO::FETCH_ASSOC);
        if ($parents) {
            $pr = $parents[array_rand($parents)];
            $parent = (int) $pr['id'];
            $depth = min(6, (int) $pr['depth'] + 1);
        }
    }
    $cStatus = random_int(0, 1000) < 32 ? 'deleted' : 'visible';
    $cBody = $cStatus === 'deleted' ? '삭제된 댓글입니다.' : $body;
    $cAt = date('Y-m-d H:i:s', $now - random_int(0, 30 * 24 * 3600));
    $insComment->execute([
        $pick,
        $uid,
        $parent,
        $cBody,
        random_int(0, 100) < 10 ? 1 : 0,
        $depth,
        $cStatus,
        $cAt,
    ]);
    $commentsInserted++;
    if ($commentsInserted % 2000 === 0) {
        fwrite(STDOUT, "  comments: {$commentsInserted}\n");
    }
}

$warBodies = [
    '국산 오너 데이터도 같이 올려주면 비교가 쉬워요.',
    '수입만 보고 고르기보다 독립 견적이 더 도움됐어요.',
    '급속 줄은 예약앱이랑 현장 순번 둘 다 경험담이 유용해요.',
    '딜러 “정상”은 항상 두 번째 의견도 받아보세요.',
    '보험 통화는 타임스탬프 찍어두면 나중에 정리 편해요.',
    'BMW vs 제네시스 주차장 글은 봄마다 사진 퀄이 올라가네요.',
    '전비 인증샷 스레드는 히터 세팅까지 적어야 공정해요.',
    '중고 급매 문자 이 패턴이면 일단 차단 리스트에 넣었어요.',
    '블박 각도 얘기는 프레임 나눠서 보면 댓글이 깔끔해져요.',
    '정비 견적 3곳 차이 크면 영수증 항목부터 비교해봐요.',
];
$stPWar = $pdo->prepare('SELECT id, depth FROM comments WHERE post_id = ? ORDER BY id DESC LIMIT 55');
$warIds = array_slice($postIds, 0, min(36, count($postIds)));
foreach ($warIds as $wpid) {
    for ($k = 0; $k < 72; $k++) {
        $uid = $userIds[array_rand($userIds)];
        $wb = $warBodies[array_rand($warBodies)];
        if (random_int(0, 100) < 18) {
            $wb .= ' ' . $warBodies[array_rand($warBodies)];
        }
        $parent = null;
        $depth = 0;
        if (random_int(0, 100) < 58) {
            $stPWar->execute([$wpid]);
            $parents = $stPWar->fetchAll(PDO::FETCH_ASSOC);
            if ($parents) {
                $pr = $parents[array_rand($parents)];
                $parent = (int) $pr['id'];
                $depth = min(6, (int) $pr['depth'] + 1);
            }
        }
        $cAt = date('Y-m-d H:i:s', $now - random_int(0, 20 * 24 * 3600));
        $insComment->execute([
            $wpid,
            $uid,
            $parent,
            $wb,
            random_int(0, 100) < 9 ? 1 : 0,
            $depth,
            'visible',
            $cAt,
        ]);
    }
}
fwrite(STDOUT, "War-thread nested pack applied.\n");

$viewCounts = array_fill_keys($postIds, 0);
$buf = [];
$flushViews = static function () use ($pdo, &$buf): void {
    if ($buf === []) {
        return;
    }
    $sql = 'INSERT INTO post_views (post_id, viewed_at) VALUES ' . implode(',', $buf);
    $pdo->exec($sql);
    $buf = [];
};

for ($v = 0; $v < $viewTarget; $v++) {
    $pid = $postIds[array_rand($postIds)];
    $viewedAt = date('Y-m-d H:i:s', $now - random_int(0, 45 * 24 * 3600));
    $viewCounts[$pid]++;
    $buf[] = '(' . $pid . ',' . $pdo->quote($viewedAt) . ')';
    if (count($buf) >= 500) {
        $flushViews();
        if (($v + 1) % 10000 === 0) {
            fwrite(STDOUT, "  views: " . ($v + 1) . "\n");
        }
    }
}
$flushViews();

$insPV = $pdo->prepare(
    'INSERT INTO post_votes (user_id, post_id, vote, created_at) VALUES (?,?,?,?)
     ON DUPLICATE KEY UPDATE vote = VALUES(vote), created_at = VALUES(created_at)'
);
foreach ($postIds as $pid) {
    if (random_int(0, 100) > 72) {
        continue;
    }
    $nVotes = random_int(1, min(28, count($userIds)));
    $shuffled = $userIds;
    shuffle($shuffled);
    $picked = array_slice($shuffled, 0, $nVotes);
    foreach ($picked as $voter) {
        $vote = random_int(0, 100) < 78 ? 1 : -1;
        $vt = date('Y-m-d H:i:s', $now - random_int(0, 20 * 24 * 3600));
        $insPV->execute([(int) $voter, $pid, $vote, $vt]);
    }
}

$idList = implode(',', array_map('intval', $postIds));
$commentRows = $pdo->query(
    "SELECT id, user_id FROM comments WHERE post_id IN ({$idList}) LIMIT 150000"
)->fetchAll(PDO::FETCH_ASSOC);

$insCV = $pdo->prepare(
    'INSERT INTO comment_votes (user_id, comment_id, vote, created_at) VALUES (?,?,?,?)
     ON DUPLICATE KEY UPDATE vote = VALUES(vote), created_at = VALUES(created_at)'
);
$cv = 0;
foreach ($commentRows as $cr) {
    if (random_int(0, 100) > 55) {
        continue;
    }
    $cid = (int) $cr['id'];
    $author = (int) $cr['user_id'];
    for ($k = 0; $k < random_int(0, 6); $k++) {
        $voter = $userIds[array_rand($userIds)];
        if ($voter === $author) {
            continue;
        }
        $vote = random_int(0, 100) < 82 ? 1 : -1;
        $vt = date('Y-m-d H:i:s', $now - random_int(0, 14 * 24 * 3600));
        try {
            $insCV->execute([$voter, $cid, $vote, $vt]);
            $cv++;
        } catch (Throwable) {
        }
    }
}
fwrite(STDOUT, "Comment vote writes (attempts): {$cv}\n");

$pdo->exec(
    "UPDATE comments c SET
        like_count = (SELECT COUNT(*) FROM comment_votes cv WHERE cv.comment_id = c.id AND cv.vote = 1),
        dislike_count = (SELECT COUNT(*) FROM comment_votes cv WHERE cv.comment_id = c.id AND cv.vote = -1)
     WHERE c.post_id IN ({$idList})"
);

$pdo->exec(
    "UPDATE posts p SET
        like_count = (SELECT COUNT(*) FROM post_votes pv WHERE pv.post_id = p.id AND pv.vote = 1),
        dislike_count = (SELECT COUNT(*) FROM post_votes pv WHERE pv.post_id = p.id AND pv.vote = -1)
     WHERE p.id IN ({$idList})"
);

$pdo->exec(
    "UPDATE posts p SET comment_count = (
        SELECT COUNT(*) FROM comments co WHERE co.post_id = p.id AND co.status = 'visible'
    ) WHERE p.id IN ({$idList})"
);

$caseViews = [];
foreach ($viewCounts as $pid => $cnt) {
    $caseViews[] = 'WHEN ' . (int) $pid . ' THEN ' . (int) $cnt;
}
$sql = 'UPDATE posts SET view_count = CASE id ' . implode(' ', $caseViews) . ' END WHERE id IN (' . $idList . ')';
$pdo->exec($sql);

$pdo->exec(
    'UPDATE categories c SET post_count = (
        SELECT COUNT(*) FROM posts p WHERE p.category_id = c.id AND p.status = \'published\'
    )'
);

$nHot = TrendingService::recomputeAllPublished();
fwrite(STDOUT, "Recomputed hot_score for {$nHot} posts (all published).\n");

$notice = <<<'TXT'
[운영] 블박·사고 판: 과실 인증샷만 허용 — 번호판 가림은 신고 대상입니다.
[운영] 중고 급매 DM 패턴 공지에 올린 6종 문자열은 자동 스팸 처리 중입니다.
[2025.01] EV 급속 줄서기 분쟁 스레드 — 일부 댓글 정지(욕설) 처리 완료.
TXT;
$events = <<<'TXT'
2024.12 겨울 전비 인증 이벤트 — 상위 20명 굿즈 (종료)
2024.10 정비 영수증 투명 공유 챌린지 — 베스트 댓글 50만 포인트 (종료)
2024.08 블박 각도 교육 캠페인 — 우수글 핀 고정 2주 (종료)
TXT;

$stSet = $pdo->prepare(
    'INSERT INTO site_settings (setting_key, setting_value) VALUES (?,?)
     ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
);
$stSet->execute(['community_operated_notice', $notice]);
$stSet->execute(['community_operated_events', $events]);
fwrite(STDOUT, "Site operated notice/events upserted.\n");

$pdo->exec(
    "UPDATE users SET banned_until = DATE_ADD(NOW(), INTERVAL 11 DAY)
     WHERE email IN ('massseed011@massseed.local','massseed023@massseed.local')"
);
fwrite(STDOUT, "Applied demo bans (2 users).\n");

$postIdPool = $pdo->query('SELECT id FROM posts ORDER BY id DESC LIMIT 400')->fetchAll(PDO::FETCH_COLUMN);
$commentIdPool = $pdo->query('SELECT id FROM comments ORDER BY id DESC LIMIT 1200')->fetchAll(PDO::FETCH_COLUMN);
if ($postIdPool && $commentIdPool && $userIds !== []) {
    $insRep = $pdo->prepare(
        'INSERT INTO reports (user_id, target_type, target_id, reason, detail, status, created_at)
         VALUES (?,?,?,?,?,?,?)'
    );
    $reasons = ['spam', 'harassment', 'offtopic', 'other', 'misinformation'];
    for ($ri = 0; $ri < 140; $ri++) {
        $rid = $userIds[array_rand($userIds)];
        if (random_int(0, 100) < 48) {
            $tt = 'post';
            $tid = (int) $postIdPool[array_rand($postIdPool)];
        } else {
            $tt = 'comment';
            $tid = (int) $commentIdPool[array_rand($commentIdPool)];
        }
        $status = random_int(0, 100) < 72 ? 'reviewed' : 'open';
        $det = random_int(0, 100) < 35 ? '자동 분류 샘플 — 시드 데모' : null;
        $insRep->execute([
            $rid,
            $tt,
            $tid,
            $reasons[array_rand($reasons)],
            $det,
            $status,
            date('Y-m-d H:i:s', $now - random_int(0, 120 * 24 * 3600)),
        ]);
    }
    fwrite(STDOUT, "Inserted demo reports.\n");
}

fwrite(STDOUT, "Done. Optional: php cron/hot_posts.php\n");
