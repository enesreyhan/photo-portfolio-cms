# Proje haritası

Çok dilli fotoğrafçı portfolyosu + yönetim paneli. Düz PHP, framework ve build adımı yok; veritabanı SQLite (`site.db`, MySQL isteğe bağlı). Aynı kod hem açık kaynak CMS (GitHub, MIT) hem de canlı site.

## Akış

- `router.php` (yalnız lokal `php -S`) ve `.htaccess` (canlı) → `index.php` ön yüz denetleyicisi: URL'yi `/{dil}/{slug}/` olarak çözer, `includes/views/*.php` görünümünü çağırır.
- `config.php` → `includes/db.php` (`DB::getConnection()`; şema ve eksik sütunlar `checkTables()` içinde açılışta kendiliğinden eklenir, ayrı migration yok) → `includes/helpers.php` (çekirdek: `get_setting`, `setting_l`, `site_t`, `item_url`, görsel ve HTML temizleme).
- Panel: `admin/*.php`, ortak üst kısım `admin/includes/header.php` (giriş kontrolü, i18n, dil çubuğu).
- Ayarların hepsi `settings` tablosunda anahtar-değer; dile bağlı olanlar `<anahtar>_<dil>` (`setting_l`).
- Tasarım: Temalar › Özelleştir = `includes/site_templates.php` (şablonlar) + `includes/design_editor.php` (alanlar, taslak) + `includes/style_presets.php` (önizleme). CSS sırası: `theme/*.css` → `main.css` → `custom.css` (ana stil) → `extra-templates.css`.

## Kurallar ve tuzaklar

- Yeni arayüz metni `site_t('TR', 'EN')` (site) veya `__a('TR', 'EN')` (panel) ile yazılır. Diğer 16 dil `includes/i18n_ui/<kod>.php` kataloglarından gelir; anahtar TR ve EN kaynak metnidir. Metin ekleyince bütün kataloglara ekle, sonra `php scripts/i18n_check.php` 0 ile çıkmalı.
- Tipik özelleştirici seçeneği: `design_editor.php`'ye alan + `custom.css`/`extra-templates.css`'e stil + kataloglara çeviri.
- Fotoğraflarda köşe yuvarlama yok (`custom.css` başındaki kural).
- Siteye özel modüller (ör. eski URL yönlendirmeleri) gitignore'daki `includes/private/` içinde; kod bunları dosya varsa açar (`field_map_enabled()`). İzlenen dosyalara, bu dosya dahil, site sahibine özel veri yazma.
- `site.db`, `content/`, `uploads/`, `processed_images/`, `deploy.sh`, `pull_db.sh` depoda değil. Deploy veritabanını göndermez: canlı içerik canlı `site.db`'de, lokale `pull_db.sh` ile çekilir.
- Test paketi yok. Kontrol: `php -l`, i18n denetimi ve `.claude/launch.json` içindeki `site` sunucusu (localhost:8000) üzerinden tarayıcıda bakmak.
- Commit mesajları kısa, nötr İngilizce.

## Son durum

Her oturumun sonunda bu bölümü güncelle: tarih, yapılan iş, yarım kalan, sıradaki. Eskiyen maddeleri sil; geçmiş git log'da. Bu dosya açık depoda: yalnız CMS işini yaz, siteye özel içerik ve sırları yazma.

**2026-12-11**
- Son işler Özelleştir seçenekleri (menü kutusu, açık/koyu zemin rengi, kapak ızgarası çerçevesi, bayraklı dil seçici, çerçevesiz Hakkımda portresi).
- Önceki oturum: proje sayfasındaki zemin değiştiricileri kaldırıldı; tema yalnız üst menüden değişiyor. Kaldırılan `inner_show_surface_switcher` değerlerini `db.php` bir kez temizliyor (`inner_surface_switcher_removed_v1`).
- Bu oturum (tipografi): kural şu: kart ve sayfa başlıkları `--header-font`, mono yalnız künye etiketlerinde. `.xt-tp-title` (mono, büyük harf), `.xt-sp-title` (gövde yazısı) ve `.xt-sb2-title` (Georgia) başlık yazı tipine geçti. Sitede tanımsız olan `--font-mono` artık `custom.css` başında `--mono-text-font`'a (JetBrains Mono) bağlı; düz `monospace` ve `ui-monospace…` yığınları bu değişkene çevrildi. Tanımsız `'ZedTextL'` adı `ZedTextFtl` yapıldı (açılır menü dil/tema hapları monospace'e düşüyordu). JetBrains Mono TTF'leri woff2 oldu (1,8 MB → 672 KB). Proje metni (`.project-lead-narrative`, `.project-narrative-block`) `max-width: 50em` (büyük ekranda ~900 px; 36em ve 44em fazla dar bulundu); ortalı müze düzeninde ve ortalanmış paragrafta `margin: auto`. Yayında; sunucudaki eski TTF'ler ve taşınmış ekran görüntüleri `cleanup_remote.sh` ile silindi.
- Bu oturum (açılış düzenleri): Çerçeveli kutu, Beyaz küp ve Foto-deneme kuralları markup'ta olmayan `.project-header-spread` / `.project-lead-visual` sınıflarını hedefliyordu; bu düzenler varsayılan geniş açılışa (1181 px üstünde 1600 px'e yayılan, metni sola yaslı) düşüyordu. Kurallar `.mono-exhibition-spread` / `.mono-spread-visual`'a bağlandı, üçü de galeriyle aynı sütuna çekildi. Foto-deneme tek sütun (başlık üstte, metin altta); iki sütunlu ızgara (solda başlık, sağda metin) denendi, beğenilmedi, kaldırıldı. Beyaz küp müze düzeninin ortalama kurallarını paylaşıyor. Hepsi yayında.
- Bu oturum (kapak slaytı): mobilde (≤768 px) sayaç hapı ve içindeki duraklat düğmesi alttaki metin kutusunun üstüne biniyordu; artık sağ altta, ilerleme çubuğunun hemen üstünde (`bottom: 10px`), metin kutusu da ona yer açıyor (`padding-bottom: 48px !important`; 900 px altındaki `!important` kuralını eziyor, güvenli alanı hesaba katıyor). Sağ üste, menünün altına koymak denendi, beğenilmedi. Kural `custom.css`'te `.hp-autoplay-toggle` stillerinin hemen altında. Masaüstü değişmedi. Yayında.
- Bu oturum (Üç panel listesi): üzerine gelince parlaklık +.13 yerine +.22 (varsayılan %75 karartmada .72 → .94); `.xt-tp-title` `clamp(1.1rem, 1.6vw, 1.5rem)`. Yalnız başlık / başlık + yer-yıl için yeni alan eklenmedi: Yazılar › "Yer ve yıl" (`pf_show_location_year`) bunu zaten yapıyor. Not: "Başlık boyutu" ayarı bu düzene bağlı değil. Yayında değil.
- Tuzak: yeni bir açılış düzeni `html.mono-inner-page .mono-exhibition-spread:not(.is-compact-header)` kuralının geniş yayılmasını (`width/margin-left/transform`) sıfırlamazsa sayfa sola kaymış görünür.
- Açık: `.xt-ss-framed .xt-ss-title` hâlâ Georgia (bilerek ayrı bir çerçeveli varyant). Space Grotesk dosyaları hâlâ TTF.
- Tuzak: bir Özelleştir alanını kaldırırken `db.php`'ye bir kerelik temizlik ekle; ayar `alan@kategori` ve `alan@item-<id>` olarak da saklanıyor.
- Tuzak: kapakta logo rengini hem CSS'deki `hp-surface-white:not(:has(...))` kuralları hem de JS'deki `is-on-light-bg` belirliyor; foto-üstü yeni bir şablon eklenince ikisine de eklenmeli.
- Açık iş: README yalnız kurulumu anlatıyor; özellik rehberi (docs) hâlâ isteniyor.
