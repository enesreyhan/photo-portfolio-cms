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
- Önceki oturum: açık zeminde triptych (`.xt-tp`) kapakta logo beyaz kalsın diye `layout_header.php` ve `custom.css`'e istisna eklendi.
- Bu oturum: proje sayfasındaki (`page.php`) zemin değiştiricileri kaldırıldı: Sergi Akışı / Kontak Baskı yanındaki açık/koyu düğmesi, klavye ipucu şeridindeki "T Tema" ve T kısayolu. Tema yalnız üst menüden değişiyor (`header_bar_show_surface` ve açılır menüdeki haplar). Özelleştir alanı `inner_show_surface_switcher` silindi; `db.php` kayıtlı genel/kategori/sayfa değerlerini bir kez temizliyor (`inner_surface_switcher_removed_v1`). `design_draft_get()` kayıtlı taslağı yeniden doğruluyor, kaldırılan alanlar yayımlanınca geri yazılmıyor. Eksik 9 çeviri eklendi, `i18n_check` 0 ile çıkıyor. İkisi de deploy bekliyor.
- Tuzak: bir Özelleştir alanını kaldırırken `db.php`'ye bir kerelik temizlik ekle; ayar `alan@kategori` ve `alan@item-<id>` olarak da saklanıyor.
- Tuzak: kapakta logo rengini hem CSS'deki `hp-surface-white:not(:has(...))` kuralları hem de JS'deki `is-on-light-bg` belirliyor; foto-üstü yeni bir şablon eklenince ikisine de eklenmeli.
- Açık iş: README yalnız kurulumu anlatıyor; özellik rehberi (docs) hâlâ isteniyor.
