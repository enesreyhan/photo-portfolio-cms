# Fotoğraf Portfolyo CMS

[English](README.md) | **Türkçe**

Fotoğrafçılar için çok dilli portfolyo sitesi ve yönetim paneli. Saf PHP ile yazıldı, veritabanı olarak SQLite kullanır (isteğe bağlı MySQL). Derleme adımı ya da çatı yok: tek klasörü sunucunuza kopyalayıp `/admin/` adresini açmanız yeterli.

![Tam ekran slaytlı ana sayfa](docs/screenshots/tr/site-home.webp)

> Tüm ekran görüntüleri bu CMS ile kurulmuş gerçek bir siteden alındı: [enesreyhan.com](https://www.enesreyhan.com). İçlerindeki fotoğraflar © Enes Reyhan'a aittir ve MIT lisansının **kapsamında değildir**.

---

## İçindekiler

- [Web sitesi](#web-sitesi)
- [Yönetim paneli](#yönetim-paneli)
- [Özellikler bir bakışta](#özellikler-bir-bakışta)
- [Performans](#performans)
- [Gereksinimler](#gereksinimler)
- [Kurulum](#kurulum)
- [İlk ayarlar](#i̇lk-ayarlar)
- [Klasör yapısı](#klasör-yapısı)
- [Güvenlik notları](#güvenlik-notları)
- [Lisans](#lisans)

Her özelliğin adım adım kullanımı: **[Kullanım rehberi](docs/guide.tr.md)**.

---

## Web sitesi

### Ana sayfa

Ana sayfa tam ekran bir slayttır: ya sizin seçtiğiniz fotoğraflar ya da bütün çalışmalarınız, her birinin başlığı, yeri ve yıllarıyla. Açık/koyu tema düğmesi ve dil menüsü üst menüdedir.

### Portfolyo listeleri

Her kategorinin (Projeler, Tekil ya da sizin oluşturduğunuz herhangi biri) seçtiğiniz düzende kendi liste sayfası olur. Burada her çalışma kapağı, başlığı, yeri ve yıllarıyla bir sütunu kaplıyor.

![Projeler liste sayfası](docs/screenshots/tr/site-projects.webp)

### Proje sayfası

Proje; yeri ve yılları, başlığı ve giriş metniyle açılır, ardından fotoğraflar gelir. Ziyaretçi **Sergi Akışı** ile **Kontak Baskı** arasında geçiş yapabilir; sağdaki sayaç nerede olduğunu gösterir.

![Proje sayfasının açılışı](docs/screenshots/tr/site-project.webp)

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/tr/site-project-story.webp" alt="Sergi akışı: fotoğrafı ve metniyle bir bölüm"></td>
    <td width="50%"><img src="docs/screenshots/tr/site-contact-sheet.webp" alt="Kontak baskı: projenin bütün fotoğrafları numaralı ızgarada"></td>
  </tr>
  <tr>
    <td><b>Sergi Akışı:</b> fotoğraflar art arda; bölümler, metinler, alıntılar ve diptiklerle.</td>
    <td><b>Kontak Baskı:</b> projenin tamamı numaralı bir ızgarada.</td>
  </tr>
</table>

### Hakkımda ve iletişim

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/tr/site-about.webp" alt="Biyografi ve portreli Hakkımda sayfası"></td>
    <td width="50%"><img src="docs/screenshots/tr/site-contact.webp" alt="İletişim formu"></td>
  </tr>
  <tr>
    <td><b>Hakkımda:</b> biyografi, portre; sergi, yayın ve ödül kronolojisi.</td>
    <td><b>İletişim:</b> mesajları panelin gelen kutusuna ve e-postanıza düşen bir form.</td>
  </tr>
</table>

### Diller

Her dilin kendi adresleri (`/tr/…`, `/de/…`) ve sayfa adları vardır. Dil seçici, dillerin kendi adlarıyla açılır liste olabilir; beşten fazla dil varsa listeye arama kutusu eklenir. Arapça ve Urduca sayfalar sağdan sola dizilir: menü, çekmece ve metin aynalanır, Arapça sayfalarda rakamlar Arap rakamıyla yazılır.

<table>
  <tr>
    <td width="40%"><img src="docs/screenshots/tr/site-language-menu.webp" alt="Arama kutulu dil menüsü"></td>
    <td width="60%"><img src="docs/screenshots/ar/site-home.webp" alt="Sağdan sola dizilen Arapça ana sayfa"></td>
  </tr>
  <tr>
    <td><b>Dil menüsü:</b> dillerin kendi adları ve arama kutusu.</td>
    <td><b>Sağdan sola:</b> Arapça ana sayfa.</td>
  </tr>
</table>

### Telefonda

<table>
  <tr>
    <td align="center"><img src="docs/screenshots/tr/site-mobile.webp" alt="Telefonda ana sayfa" width="240"></td>
    <td align="center"><img src="docs/screenshots/tr/site-mobile-menu.webp" alt="Telefonda açık menü" width="240"></td>
    <td align="center"><img src="docs/screenshots/tr/site-mobile-project.webp" alt="Telefonda proje sayfası" width="240"></td>
  </tr>
</table>

Bütün sayfalar mobil uyumludur. Küçük ekranlarda menü; sayfalar, tema düğmesi ve dillerle birlikte açılır.

---

## Yönetim paneli

### Kurulum sihirbazı

`/admin/` adresini ilk açtığınızda sihirbaz önce **kurulum dilini** (18 dil), ardından ilk yönetici hesabını sorar. Yönetim paneli ve giriş ekranı seçtiğiniz dilde açılır.

<table>
  <tr>
    <td align="center"><img src="docs/screenshots/tr/setup-language.webp" alt="Kurulum dilini seçin" width="360"></td>
    <td align="center"><img src="docs/screenshots/tr/setup-account.webp" alt="Yönetici hesabını oluşturun" width="360"></td>
  </tr>
  <tr>
    <td align="center">1. Dili seçin</td>
    <td align="center">2. Hesabınızı oluşturun</td>
  </tr>
</table>

### Genel bakış

Panelin açılış ekranı son 30 günün ziyaretçilerini (Google Analytics bağlıysa), yayındaki çalışmaları, medyayı ve okunmamış mesajları gösterir; altında son düzenlenen çalışmalar ile bakım modu, ana sayfa seçkisi, blog, iletişim sayfası, yasal metinler ve çerez onayının durumu yer alır.

![Genel bakış](docs/screenshots/tr/admin-dashboard.webp)

### Sayfalar

Sitenin bütün sayfaları tek listede: sabit sayfalar, liste sayfaları ve her çalışma; adresi, durumu ve menüdeki yeriyle. **Menü ve önizleme** sekmesinde menü sırasını sürükleyerek değiştirirsiniz.

![Sayfalar](docs/screenshots/tr/admin-pages.webp)

### Çalışma düzenleyici

Her dil için başlık, kısa açıklama, konum ve yıl; zengin metin editörüyle giriş metni. Yan panelde içerik türü, her dilin sayfa adresi, odak noktasıyla kapak görseli, yayın tarihi, sıra, yayın durumu, erişim parolası ve eski adresler bulunur. Üstteki çubuk içerik dilini değiştirir, **Çeviri** bir dili başka bir dilden doldurur.

![Çalışma düzenleyici](docs/screenshots/tr/admin-editor.webp)

Altında **hikâye tuvali** bulunur: fotoğrafları sürükleyerek sıralayın; bölüm, metin, alıntı ve video ekleyin; kapağı işaretleyin; bir fotoğrafı tam boy, solda ya da sağda yerleştirin, iki fotoğrafı diptik yapın ve her karenin altyazısını yazın. Yan paneli gizlerseniz (Ctrl/Cmd + ]) tuval bütün genişliği kullanır.

![Hikâye tuvali](docs/screenshots/tr/admin-story-canvas.webp)

### Medya kütüphanesi

Sürükle-bırak toplu yükleme, klasörler, arama ve filtreler (ülke, şehir, kategori, proje, yıl ve kamera, diyafram, enstantane, ISO gibi EXIF bilgileri). Her yükleme AVIF ve WebP'ye dönüştürülür, EXIF bilgisi okunur. Dünya haritası fotoğraflarınızı şehirlere göre gruplar. Bir fotoğrafı silmeden önce kütüphane onun nerede kullanıldığını söyler.

![Medya kütüphanesi](docs/screenshots/tr/admin-media.webp)

### Temalar ve tasarım düzenleyici

Dört grupta (ızgara, tek fotoğraf, yatay, hikâye ve liste) 26 düzen; her biri kendi fotoğraflarınızla önizlenir. **Özelleştir** tasarım düzenleyiciyi açar: renkler, yazı tipleri, düğmeler ve formlar, site adı ve logo, menü, alt bilgi ve her sayfa türü; masaüstü ve telefon önizlemesiyle. Değişiklikler yayınlayana kadar yalnız sizin gördüğünüz bir taslakta kalır; son üç yayınlanmış görünüme geri dönebilirsiniz.

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/tr/admin-themes.webp" alt="Tema galerisi"></td>
    <td width="50%"><img src="docs/screenshots/tr/admin-customize.webp" alt="Tasarım düzenleyici"></td>
  </tr>
  <tr>
    <td><b>Temalar:</b> kullanılan düzen ve galeri.</td>
    <td><b>Tasarım düzenleyici:</b> solda bölümler, sağda canlı önizleme.</td>
  </tr>
</table>

### Diller

18 hazır dilden birini tek tıkla ekleyin, yayınlayın ya da gizleyin; varsayılan dili, panel dilini ve eksik metinler için yedek dili seçin. **Çeviri tablosu** iki dilin içeriğini yan yana gösterir; boş alanlar otomatik çevrilip topluca kaydedilebilir.

**Hazır diller:** Türkçe, İngilizce, Portekizce, Korece, Hintçe, Urduca, Malayca, Fransızca, Almanca, İspanyolca, İtalyanca, Rusça, Çince, Japonca, Arapça, Yunanca, Ermenice ve Batı Ermenicesi.

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/tr/admin-languages.webp" alt="Sitedeki diller"></td>
    <td width="50%"><img src="docs/screenshots/tr/admin-translations.webp" alt="Çeviri tablosu"></td>
  </tr>
  <tr>
    <td><b>Diller:</b> yayın durumu, varsayılan dil ve panel dili.</td>
    <td><b>Çeviri tablosu:</b> kaynak ve hedef dil yan yana.</td>
  </tr>
</table>

### Site ayarları

**Genel** (dile göre site başlığı ve açıklaması, site sahibi, iletişim e-postası, sosyal medya, bakım modu, duyuru bandı), **Logo**, **Sayfalar & özellikler**, **URL yönetimi**, **Diller**, **Gizlilik** (aydınlatma metni ve çerez onayı), **Entegrasyonlar** (Google Analytics, Google Haritalar) ve **Hesap & yedek**.

![Site ayarları](docs/screenshots/tr/admin-settings.webp)

---

## Özellikler bir bakışta

| Alan | Neler var |
| --- | --- |
| **Portfolyo** | Kendi kategorileriniz, hikâye tuvali (fotoğraf, bölüm, metin, alıntı, video), kapak ve odak noktası, kontak baskı görünümü, yayında / gizli bağlantı / taslak, parolalı çalışmalar, eski adreslerden yönlendirme |
| **Ana sayfa** | Seçki ya da bütün çalışmalardan slayt, 26 tema, taslak, yayın ve geri alma destekli tasarım düzenleyici |
| **Medya** | Toplu yükleme, klasörler, EXIF, otomatik AVIF/WebP, filtreler, dünya haritası, "kullanımda" uyarısı |
| **Diller** | Site ve panel için 18 dil, dile göre adresler, sağdan sola düzen, aramalı dil menüsü, yedek dil, çeviri tablosu, otomatik çeviri |
| **Sayfalar** | Hakkımda, İletişim (form + gelen kutusu, CAPTCHA'sız spam süzgeci), Blog, KVKK aydınlatma metni |
| **SEO** | Dil karşılıklarıyla site haritası, RSS/Atom, Schema.org, Open Graph, temiz URL'ler |
| **Yönetim paneli** | Açık ve koyu tema, hızlı arama (Ctrl/Cmd + K), klavye kısayolları, telefonda kullanım |
| **Diğer** | Çerez onayı (analiz yalnız onaydan sonra), panelde Google Analytics 4 istatistikleri, bakım modu, duyuru bandı, veritabanı yedeği indirme, giriş denemesi sınırı |

---

## Performans

[enesreyhan.com](https://www.enesreyhan.com) için [PageSpeed Insights](https://pagespeed.web.dev/analysis/https-www-enesreyhan-com/bb3tm1ul696frarrvs5dl8) sonuçları (Aralık 2026):

| | Performans | Erişilebilirlik | En İyi Uygulamalar | SEO |
| --- | :---: | :---: | :---: | :---: |
| **Mobil** | 100 | 100 | 100 | 100 |
| **Masaüstü** | 100 | 100 | 100 | 100 |

---

## Gereksinimler

- PHP **8.1+** (8.2+ önerilir)
- PHP eklentileri: `pdo_sqlite`, `gd` (AVIF için GD'nin AVIF desteği), `mbstring`, `json`
- İsteğe bağlı: `curl` ve `openssl` (Google Analytics, otomatik çeviri), `exif`
- Apache/LiteSpeed (`.htaccess` ile) veya PHP'nin yerleşik sunucusu (geliştirme için)

## Kurulum

### Yerelde denemek

```bash
git clone https://github.com/enesreyhan/photo-portfolio-cms.git portfolyo
cd portfolyo
./start.sh            # ya da: php -S localhost:8000 router.php
```

Tarayıcıda `http://localhost:8000/admin/` adresini açın.

### Sunucuya kurmak (cPanel / paylaşımlı hosting)

1. [Sürümler sayfasından](https://github.com/enesreyhan/photo-portfolio-cms/releases/latest) en son sürümü (**Source code (zip)**) indirip açın.
2. Açılan klasörün **içindekileri** alan adınızın kök klasörüne (`public_html`) yükleyin.
3. PHP'nin bu klasöre yazabildiğinden emin olun (`site.db`, `uploads/`, `processed_images/` burada oluşur).
4. `https://alanadiniz.com/admin/` adresini açın.

### İlk açılış

1. **Kurulum dilini seçin.** Yönetim paneli bu dilde açılır.
2. **Yönetici hesabını oluşturun:** kullanıcı adı, adınız (telif ve künye metinlerinde görünür), e-posta, parola.
3. Panel açılır. Sitede Hakkımda ve İletişim sayfaları ile menü hazırdır. Portfolyo kategorilerinizi (ör. Projeler, Seriler) **Sayfalar › Yeni › Yeni liste sayfası** ile ekleyin, ardından çalışmalarınızı yükleyin.

Veritabanı (`site.db`) ilk istekte otomatik oluşturulur; ayrıca bir kurulum adımı gerekmez.

### Parolayı unuttuysanız

```bash
php scripts/reset-password.php <kullanici_adi>
```

### MySQL kullanmak (isteğe bağlı)

Varsayılan SQLite'tır. MySQL için sunucu ortam değişkenlerini tanımlayın: `DB_DRIVER=mysql`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` (bkz. `config.php`).

## İlk ayarlar

- **Site ayarları › Genel:** site başlığı, açıklama, site sahibi, e-posta, telefon, sosyal medya.
- **Site ayarları › Logo:** amblem, tam logo ve favicon yükleyin.
- **Temalar:** bir düzen seçip **Özelleştir** ile ayarlayın.
- **Site ayarları › Diller:** site dillerini ekleyin ya da gizleyin; sayfa adlarını ve adreslerini **URL yönetimi**'nden değiştirin.
- **Site ayarları › Gizlilik:** Google Analytics'i eklemeden önce aydınlatma metni ve çerez onayı.

## Klasör yapısı

| Klasör | İçerik |
| --- | --- |
| `admin/` | Yönetim paneli |
| `includes/` | Ortak PHP kodu, görünümler (`views/`), dil dosyaları |
| `api/` | İletişim formu uç noktası |
| `assets/brand/` | Varsayılan amblem, favicon ve portre yer tutucusu |
| `scripts/` | Komut satırı araçları (görsel dönüştürme, medya eşitleme, parola sıfırlama) |
| `docs/` | Kullanım rehberi ve README'lerdeki ekran görüntüleri |
| `uploads/`, `processed_images/` | Yüklenen ve dönüştürülen görseller (otomatik oluşur, depoda yok) |

`includes/private/` klasörü depoda yer almaz; siteye özel modüller (eski URL yönlendirmeleri gibi) için kullanılabilir. Bu klasör yoksa ilgili özellikler kapalıdır.

## Güvenlik notları

- `site.db`, `.env*` ve yedek dosyaları `.htaccess` ile web'den erişime kapalıdır; yine de veritabanını mümkünse web kökü dışında tutun.
- Yönetim paneli giriş denemelerini sınırlar ve CSRF koruması kullanır. Parola korumalı çalışmalar da aynı deneme sınırını kullanır.
- Korumalı çalışmaların parolaları hash'lenerek saklanır, bu yüzden panel onları tekrar gösteremez. Unutursanız yeni bir parola belirleyin.
- Sayfa ve çalışma içeriğindeki HTML gösterilmeden önce temizlenir: betikler, olay nitelikleri (`onclick` vb.) ve `javascript:` bağlantıları kaldırılır; yerleştirmelerden yalnızca YouTube ve Vimeo korunur. Başka servislerin yerleştirme kodları (Instagram, Spotify, Google Haritalar…) silinir.
- Sitenizin yanıt verdiği alan adlarını tanımlayın; böylece sahte bir `Host` başlığı bağlantılara, site haritasına veya e-postalara sızamaz. `ALLOWED_HOSTS` ortam değişkenini (`ALLOWED_HOSTS=example.com,www.example.com`) ya da dizi döndüren bir `includes/private/hosts.php` dosyasını (`<?php return ['www.example.com', 'example.com'];`) kullanın. Bilinmeyen bir alan adı geldiğinde listedeki ilk ad kullanılır. İkisi de yoksa her alan adı kabul edilir.

## Lisans

Kod MIT lisanslıdır, bkz. [LICENSE](LICENSE). Yazı tipleri (JetBrains Mono, Space Grotesk, Zed) kendi açık lisanslarıyla (SIL OFL) dağıtılır. `docs/screenshots/` içindeki fotoğraflar © Enes Reyhan'a aittir, tüm hakları saklıdır.
