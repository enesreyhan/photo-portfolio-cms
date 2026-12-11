<?php
/**
 * admin/api-search.php
 * Panelin hızlı araması (⌘K): panel sayfaları ve bütün kayıtlar.
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';

header('Content-Type: application/json; charset=utf-8');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'error' => 'Yetkisiz erişim.']);
    exit;
}

$q = trim($_GET['q'] ?? '');
if (mb_strlen($q, 'UTF-8') < 1) {
    echo json_encode(['success' => true, 'results' => []]);
    exit;
}

$pdo = DB::getConnection();
$likeQ = '%' . $q . '%';

$typeMap = [
    'page' => __a('Sayfa', 'Page'),
];

// Panel İngilizce vb. ise önce EN adı, Türkçe ise TR adı
$pick = fn(string $tr, string $en): string => ($admin_lang === 'tr') ? ($tr ?: $en) : ($en ?: $tr);

$catRows = $pdo->query("SELECT `key_slug`, `name_tr`, `name_en` FROM `categories` ORDER BY `weight` ASC, `id` ASC")->fetchAll(PDO::FETCH_ASSOC);
foreach ($catRows as $cr) {
    $typeMap[$cr['key_slug']] = $pick((string)$cr['name_tr'], (string)$cr['name_en']);
}

$results = [];

// 1. Panel sayfaları (panel dilinde; arama başlık ve açıklamada)
$b_page = __a('Sayfa', 'Page');
$b_menu = __a('Menü', 'Menu');
$b_set  = __a('Ayar', 'Setting');
$b_des  = __a('Tasarım', 'Design');
$des    = $b_des . ' › ';
$systemPages = [
    ['title' => __a('tab_slides'), 'sub' => __a('Ana sayfadaki fotoğraf ve hikaye seçkisi', 'Photos and stories featured on the homepage'), 'url' => url('admin/homepage.php'), 'badge' => $b_page],
    ['title' => __a('Portfolyo', 'Portfolio'), 'sub' => __a('Çalışmalar ve kategori filtreleri', 'Works and category filters'), 'url' => url('admin/portfolio.php'), 'badge' => $b_menu],
    ['title' => __a('Kategoriler', 'Categories'), 'sub' => __a('Portfolyo kategorilerini ekle, düzenle, sil', 'Add, edit and delete portfolio categories'), 'url' => url('admin/categories.php'), 'badge' => $b_set],
];
foreach ($catRows as $cr) {
    $cLabel = $pick((string)$cr['name_tr'], (string)$cr['name_en']);
    $systemPages[] = [
        'title' => $cLabel,
        'sub'   => sprintf(__a('%s kategorisindeki çalışmalar', 'Works in %s'), $cLabel),
        'url'   => url('admin/portfolio.php?cat=' . urlencode($cr['key_slug'])),
        'badge' => __a('Kategori', 'Category'),
    ];
}
$systemPages = array_merge($systemPages, [
    ['title' => __a('Blog', 'Blog'), 'sub' => __a('Yazılar, saha günlükleri ve haberler', 'Articles, field notes and news'), 'url' => url('admin/blog.php'), 'badge' => $b_menu],
    ['title' => __a('Yeni blog yazısı', 'New blog post'), 'sub' => __a('Yazı düzenleyicisini boş açar', 'Opens an empty post editor'), 'url' => url('admin/blog-edit.php'), 'badge' => __a('Yazı', 'Post')],
    ['title' => __a('menu_messages'), 'sub' => __a('İletişim formundan gelen mesajlar', 'Messages from the contact form'), 'url' => url('admin/messages.php'), 'badge' => $b_menu],
    ['title' => __a('Hakkımda', 'About'), 'sub' => __a('Biyografi, kronoloji ve saha görevleri', 'Biography, timeline and assignments'), 'url' => url('admin/about.php'), 'badge' => $b_page],
    ['title' => __a('menu_media'), 'sub' => __a('Görsel arşivi ve dosyalar', 'Image archive and files'), 'url' => url('admin/media.php'), 'badge' => $b_menu],
    ['title' => __a('Görsel dönüştürücü', 'Image converter'), 'sub' => __a('Toplu AVIF ve WebP dönüştürme', 'Batch AVIF and WebP conversion'), 'url' => url('admin/convert-images.php'), 'badge' => __a('Araç', 'Tool')],
    ['title' => __a('Temalar', 'Themes'), 'sub' => __a('Tema seçimi ve Özelleştir: renkler, yazı tipleri, logo, menü, alt bilgi ve sayfalar', 'Theme choice and Customize: colors, fonts, logo, menu, footer and pages'), 'url' => url('admin/templates.php'), 'badge' => $b_des],
    ['title' => $des . __a('Ana sayfa', 'Homepage'), 'sub' => __a('Ana sayfa düzeni, slayt, yazılar ve renkler', 'Homepage layout, slideshow, text and colors'), 'url' => url('admin/templates.php?design=home'), 'badge' => $b_des],
    ['title' => $des . __a('Proje listeleri', 'Project lists'), 'sub' => __a('Portfolyo liste sayfalarının düzeni', 'Layout of portfolio list pages'), 'url' => url('admin/templates.php?design=lists'), 'badge' => $b_des],
    ['title' => $des . __a('Proje sayfası', 'Project page'), 'sub' => __a('Proje, seri ve tekil sayfa düzeni', 'Layout of project, series and single pages'), 'url' => url('admin/templates.php?design=project'), 'badge' => $b_des],
    ['title' => $des . __a('Blog', 'Blog'), 'sub' => __a('Blog sayfasının düzeni', 'Layout of the blog page'), 'url' => url('admin/templates.php?design=blog'), 'badge' => $b_des],
    ['title' => $des . __a('İletişim', 'Contact'), 'sub' => __a('İletişim sayfasının düzeni ve form', 'Contact page layout and form'), 'url' => url('admin/templates.php?design=contact'), 'badge' => $b_des],
    ['title' => $des . __a('Hakkımda', 'About'), 'sub' => __a('Hakkımda sayfasının düzeni', 'Layout of the about page'), 'url' => url('admin/templates.php?design=about'), 'badge' => $b_des],
    ['title' => $des . __a('Site adı ve logo', 'Site name and logo'), 'sub' => __a('Sol üstte isim, logo ve simge', 'Name, logo and icon at the top left'), 'url' => url('admin/templates.php?design=logo'), 'badge' => $b_des],
    ['title' => $des . __a('Menü', 'Menu'), 'sub' => __a('Menünün yeri, görünüşü ve hamburger menü', 'Menu position, look and hamburger menu'), 'url' => url('admin/templates.php?design=menu'), 'badge' => $b_des],
    ['title' => $des . __a('Alt bilgi', 'Footer'), 'sub' => __a('Telif yazısı, sosyal medya simgeleri ve düzen', 'Copyright text, social icons and layout'), 'url' => url('admin/templates.php?design=footer'), 'badge' => $b_des],
    ['title' => __a('Alt bilgideki ek bağlantılar', 'Extra footer links'), 'sub' => __a('Yalnızca sayfa altında görünen bağlantılar', 'Links shown only in the footer'), 'url' => url('admin/settings.php#alt-bilgi-baglantilari'), 'badge' => $b_set],
    ['title' => __a('URL yönetimi', 'URL management'), 'sub' => __a('Sabit sayfaların ve kategorilerin başlıkları ve kalıcı adresleri', 'Titles and permalinks of fixed pages and categories'), 'url' => url('admin/page-names.php'), 'badge' => $b_set],
    ['title' => __a('Diller ve çeviri', 'Languages and translation'), 'sub' => __a('Etkin site dilleri, varsayılan dil ve çeviri tablosu', 'Active site languages, default language and translation table'), 'url' => url('admin/languages.php'), 'badge' => $b_set],
    ['title' => __a('menu_settings'), 'sub' => __a('Genel ayarlar, iletişim, blog, sosyal medya, SEO ve güvenlik', 'General, contact, blog, social media, SEO and security'), 'url' => url('admin/settings.php'), 'badge' => $b_set],
    ['title' => __a('Sayfalar ve menü', 'Pages and menu'), 'sub' => __a('Üst menü sırası, bağlantılar ve ayraçlar', 'Top menu order, links and dividers'), 'url' => url('admin/pages.php'), 'badge' => $b_set],
    ['title' => __a('menu_stats'), 'sub' => __a('Ziyaretçi ve portfolyo raporları (Google Analytics)', 'Visitor and portfolio reports (Google Analytics)'), 'url' => url('admin/stats.php'), 'badge' => __a('Rapor', 'Report')],
]);

foreach ($systemPages as $page) {
    if (mb_stripos($page['title'], $q) !== false || mb_stripos($page['sub'], $q) !== false) {
        $results[] = [
            'type'     => 'menu',
            'title'    => $page['title'],
            'sub'      => $page['sub'],
            'url'      => $page['url'],
            'badge'    => $page['badge'],
            'thumb'    => null,
            'external' => !empty($page['external'])
        ];
    }
}

// 2. Veritabanındaki Tüm İçerikler (Projeler, Seriler, Tekiller, Jurnal)
// Adres her dilin slug sütunundan kurulur (slug_hy, slug_zh…); gösterilen, sitenin varsayılan dilindeki adres
$slugSel = implode(', ', array_map(fn($c) => '`' . $c . '`', get_table_slug_columns($pdo, 'items')));
$defLang = get_default_language();
$stmt = $pdo->prepare("
    SELECT id, type, {$slugSel}, title_tr, title_en, description_tr, description_en, cover_image, location, year, date, status
    FROM `items`
    WHERE `title_tr` LIKE :q 
       OR `title_en` LIKE :q 
       OR `slug` LIKE :q 
       OR `slug_en` LIKE :q 
       OR `slug_tr` LIKE :q 
       OR `description_tr` LIKE :q 
       OR `description_en` LIKE :q 
       OR `location` LIKE :q 
       OR `year` LIKE :q
    ORDER BY `updated_at` DESC
    LIMIT 20
");
$stmt->execute([':q' => $likeQ]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($items as $item) {
    $title = $pick((string)$item['title_tr'], (string)$item['title_en']) ?: $item['slug'];
    $subParts = [];
    if (!empty($item['year'])) $subParts[] = $item['year'];
    if (!empty($item['location'])) $subParts[] = $item['location'];
    $subParts[] = parse_url(item_url($item, $defLang), PHP_URL_PATH) ?: '';
    if ($item['status'] === 'draft') $subParts[] = __a('Taslak', 'Draft');

    $thumbUrl = null;
    if (!empty($item['cover_image'])) {
        $clean = ltrim($item['cover_image'], '/');
        $thumbUrl = str_starts_with($clean, 'http') ? $clean : url($clean);
    }

    $results[] = [
        'type'     => 'item',
        'itemType' => $item['type'],
        'title'    => $title,
        'sub'      => implode(' • ', $subParts),
        'url'      => ($item['type'] === 'blog') ? url('admin/blog-edit.php?id=' . $item['id']) : url('admin/item-edit.php?id=' . $item['id']),
        'badge'    => $typeMap[$item['type']] ?? ucfirst($item['type']),
        'thumb'    => $thumbUrl,
        'status'   => $item['status']
    ];
}

echo json_encode([
    'success' => true,
    'query'   => $q,
    'count'   => count($results),
    'results' => $results
]);
