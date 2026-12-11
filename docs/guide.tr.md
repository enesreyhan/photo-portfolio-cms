# Kullanım rehberi

[English](guide.md) | **Türkçe**

Yönetim panelindeki günlük işler nasıl yapılır. Kurulum için [README](../README.tr.md)'ye bakın.

## İçindekiler

- [Çalışma eklemek](#çalışma-eklemek)
- [Hikâyeyi kurmak](#hikâyeyi-kurmak)
- [Yayın durumu ve parolalı çalışmalar](#yayın-durumu-ve-parolalı-çalışmalar)
- [Eski adresler ve yönlendirme](#eski-adresler-ve-yönlendirme)
- [Ana sayfa](#ana-sayfa)
- [Temalar ve tasarım düzenleyici](#temalar-ve-tasarım-düzenleyici)
- [Diller ve çeviri](#diller-ve-çeviri)
- [Blog, Hakkımda ve İletişim](#blog-hakkımda-ve-i̇letişim)
- [Medya kütüphanesi](#medya-kütüphanesi)
- [İstatistikler](#i̇statistikler)
- [Gizlilik ve çerezler](#gizlilik-ve-çerezler)
- [Bakım modu ve duyuru bandı](#bakım-modu-ve-duyuru-bandı)
- [Yedek](#yedek)
- [Metinde kısa kodlar](#metinde-kısa-kodlar)
- [Klavye kısayolları](#klavye-kısayolları)
- [Komut satırı araçları](#komut-satırı-araçları)
- [Akışlar ve SEO](#akışlar-ve-seo)

---

## Çalışma eklemek

1. Henüz yoksa önce bir liste sayfası açın: **Sayfalar › Yeni › Yeni liste sayfası** (ör. "Projeler" ya da "Seriler"). Her liste sayfası kendi adresi olan bir kategoridir.
2. **Portfolyo** altında kategoriyi açıp yeni bir çalışma ekleyin.
3. Her dil için başlığı, kısa açıklamayı, yeri ve yılı, bir de giriş metnini doldurun.
4. Yan panelden **kapak görselini** seçin. Kapağa tıklayarak **odak noktasını** belirleyin: görsel kırpıldığında görünür kalacak bölge. **Merkeze sıfırla** odak noktasını kaldırır.
5. Her dil için **sayfa adresini** kontrol edin (`/tr/calismaniz/`). Boş bırakırsanız kaydederken başlıktan üretilir.
6. Düğmeyle ya da **Ctrl/Cmd + S** ile kaydedin.

**Sıra** listelerdeki yeri belirler: küçük sayı önce gelir. **Yayın tarihi** sitede görünür ve RSS ile Atom akışlarının sırasını belirler.

## Hikâyeyi kurmak

Düzenleyicinin altındaki **hikâye tuvali** proje sayfasının gövdesidir. Bloklar ekleyip sürükleyerek sıralayın:

| Blok | Ne için |
| --- | --- |
| Fotoğraf | Altyazılı tek görsel. Düzenler: tam genişlik, diptik (yan yana iki fotoğraf), sol, sağ |
| Bölüm | Hikâyenin yeni bir kısmını açan başlık ve kısa giriş |
| Metin | Fotoğraflar arasında bir paragraf; solda ya da sağda duran metin yanındaki blokla eşleşir |
| Alıntı | Öne çıkan bir cümle |
| Video | YouTube videosu |

Her fotoğrafın kendi altyazısı ve odak noktası vardır, kapak da yapılabilir. Izgara görünümü bütün fotoğrafları küçük resim olarak gösterir; uzun bir projeyi sıralamanın en hızlı yolu budur.

## Yayın durumu ve parolalı çalışmalar

| Durum | Kim görür |
| --- | --- |
| Yayında | Herkes; listelerde, ana sayfada ve site haritasında yer alır |
| Gizli bağlantı | Bağlantısı olan herkes; listelere, ana sayfaya, site haritasına ve önceki/sonraki bağlantılarına girmez |
| Taslak | Yalnız siz, giriş yapmışken |

**Erişim parolası** çalışmayı bir parola ekranının arkasına alır (arama motorları dizinlemez). Parolayı giren ziyaretçi oturum boyunca içeri girebilir. Parolalar şifrelenmiş saklanır, bu yüzden yeniden gösterilemez: unutursanız yenisini belirleyin. Hatalı parolalar panel girişiyle aynı sınırı paylaşır: bir adresten 5 hatalı deneme 15 dakikalık kilit getirir.

## Eski adresler ve yönlendirme

Bir çalışmanın adını değiştirdiğinizde önceki adresini **Eski adresler (buraya yönlendirilir)** alanına yazın, örneğin `/tr/eski-ad/`. Eski adresi açan ziyaretçiler ve arama motorları kalıcı (301) yönlendirmeyle yeni adrese gider; bağlantılar ve sıralamalar korunur.

Sayfa ve kategori adları, her dildeki adresleriyle birlikte **Site ayarları › URL Yönetimi**'nden değiştirilir.

## Ana sayfa

Ana sayfada ne görüneceğini **Temalar › Özelleştir › Ana sayfa › Ana sayfada ne görünsün** belirler:

- **Ana sayfa seçkisi:** yalnız sol menüdeki **Ana sayfa seçkisi** ekranında seçtiğiniz fotoğraflar. Her slaytta fotoğraf, her dil için başlık ve açıklama, yer, yıl, isteğe bağlı bağlantı ve sıra vardır. **Portfolyodan aktar** bir çalışmanın kapağını tek adımda ekler. Yayında olmayan bir çalışmaya bağlı slaytlar gizlenir.
- **Bütün çalışmalar:** kapağı olan bütün yayındaki çalışmalar, en yeniden eskiye.

## Temalar ve tasarım düzenleyici

**Temalar** 26 düzeni sizin fotoğraflarınızla önizler. Birine tıklayıp neler sunduğuna bakın, sonra tasarım düzenleyiciyi açmak için **Özelleştir**'e basın.

- Düzenleyicide ana seçimler (zemin, yazı ve vurgu rengi, yazı tipleri) için bir **Temel** sekmesi, bölüm bölüm bütün ayarlar için bir **Gelişmiş** sekmesi var.
- **Yayınla**'ya basana kadar ziyaretçiler hiçbir değişiklik görmez. O zamana kadar düzenlemeleriniz yalnız sizin önizlemede gördüğünüz bir taslaktır; **Değişiklikleri sil** taslağı atar.
- **Hangi sayfa:** liste sayfaları ve proje sayfaları ortak ayarları paylaşır. Tek bir sayfa seçip **Bu sayfaya özel ayar yap**'a basarsanız o sayfayı ayrıca biçimlendirebilirsiniz; **Ortak ayarlara dön** onu ortak görünüme geri alır.
- Yayınladıktan sonra son üç görünüm saklanır. **Temalar**'ın üstündeki çubukta **Önceki görünüme dön** düğmesi çıkar.

## Diller ve çeviri

- **Site ayarları › Diller** dil ekler (sağdan sola yazılan Arapça ve Urduca dahil 18 hazır dil), dilleri yayına alır ya da gizler; sitenin kök adresinin **açılış dilini**, **panel dilini** ve dil seçicinin görünümünü belirler.
- Her dilin kendi adresleri vardır: `/tr/…`, `/en/…`. Kök adres ziyaretçiyi önce son kullandığı dile, sonra (bu seçenek açıksa) tarayıcısının diline, sonra açılış diline gönderir.
- Her dilin bir **yedek dili** vardır: bir metin eksikse boşluk yerine yedek dildeki metin görünür.
- Gizlenmiş ya da kaldırılmış bir dil açıldığında site varsayılan dile yönlendirebilir ya da "bulunamadı" yanıtı verebilir.
- **Çeviri tablosu** (Diller'in yanında) bütün dillerin içeriğini yan yana gösterir. Boş alanlar otomatik çeviriyle doldurulup topluca kaydedilebilir.

Otomatik çeviri Google Translate'in ücretsiz hizmetini, olmazsa MyMemory'yi kullanır. API anahtarı gerekmez. Günlük kotayı yükseltmek için sitenin iletişim e-postası her istekle birlikte MyMemory'ye gönderilir.

## Blog, Hakkımda ve İletişim

- **Blog:** **Site ayarları › Sayfalar & Özellikler**'den açılır. Yazıların başlığı, adresi, özeti, konusu ya da yeri, gövdesi, odak noktalı kapağı, durumu (yayında, gizli bağlantı, taslak), tarihi ve sırası vardır. Blogun görünümü tasarım düzenleyiciden ayarlanır.
- **Hakkımda:** biyografi, portre ve sergi, dergi, kitap, basın, TV ve ödüllerden oluşan bir zaman çizelgesi; her kayıtta yıl, bağlantı ve mekân.
- **İletişim:** form her mesajı **Gelen mesajlar**'a kaydeder ve **Site ayarları › Genel**'deki iletişim adresine e-postayla gönderir. E-posta PHP `mail()` ile gider, yani sunucunuzun e-posta gönderebilmesi gerekir; yerel makinede hiçbir şey gönderilmez. İstenmeyen mesajlar CAPTCHA olmadan süzülür: gizli tuzak alanlar, süre kontrolü, bağlantı sınırı ve adres başına sınır (10 dakikada 5, günde 15 mesaj). Google Maps API anahtarıyla (**Entegrasyonlar**) iletişim sayfasında harita gösterilebilir.

## Medya kütüphanesi

- Dosyaları kütüphaneye sürükleyerek birçoğunu birden yükleyin. Her yükleme AVIF ve WebP'ye dönüştürülür, EXIF bilgisi (makine, objektif, diyafram, enstantane, ISO, tarih) okunur.
- Klasörler, arama ve süzgeçler (ülke, şehir, yıl, makine…) büyük arşivlerde işinizi kolaylaştırır. `/` tuşu arama kutusuna geçer.
- Bir fotoğrafı silmeden önce kütüphane onun nerede kullanıldığını gösterir.
- **Site ayarları › Sayfalar & Özellikler** fotoğrafların sitede nasıl görüntüleneceğini belirler: tam ekran görüntüleyici, düğmeleri (sayaç, slayt gösterisi, yakınlaştırma, makine ve EXIF bilgisi) ve sağ tık/sürükleme koruması.

## İstatistikler

İki ayrı adım var:

1. **İzleme:** Google Analytics 4 **ölçüm kimliğinizi** (`G-XXXXXXXXXX`) **Site ayarları › Entegrasyonlar**'a yazın. Analytics yalnız ziyaretçi çerezleri kabul ettikten sonra yüklenir.
2. **İstatistikler sayfası:** sayıları panelin içinde görmek için **İstatistikler**'i açın; GA4 **mülk kimliğini** (yalnız rakamlar) ve bir Google Cloud **hizmet hesabı JSON anahtarını** girin. Analytics Data API'yi etkinleştirin, hizmet hesabını oluşturun, anahtarını indirin ve hesabın e-posta adresini Google Analytics'e görüntüleyici olarak ekleyin. **Bağlantıyı test et** kurulumu denetler. Bağlantı kurulana kadar sayfa örnek veri gösterir.

## Gizlilik ve çerezler

**Site ayarları › Gizlilik**:

- **Yasal metinler** bir gizlilik bildirimi ekler; metni her dil için ayrı düzenlenir.
- **Çerez onayı** her dilde metinleri ve politika bağlantısıyla bir bant gösterir (köşede kutu ya da tam genişlikte şerit). Kabul ve Reddet eşit ağırlıktadır, ziyaretçi kabul edene kadar analiz kapalıdır, seçim 180 gün saklanır. Ziyaretçiler seçimlerini alt bilgideki "Çerez Tercihleri" bağlantısından değiştirebilir. **Herkesten yeniden onay iste** bütün seçimleri sıfırlar; ör. politikayı değiştirdiğinizde.

## Bakım modu ve duyuru bandı

İkisi de **Site ayarları › Genel**'de:

- **Bakım modu** ziyaretçilere başlığınızı ve mesajınızı (her dilde) gösteren bir sayfa açar ve arama motorlarına sonra gelmelerini söyler (HTTP 503). Giriş yapmışken siteyi görmeye devam edersiniz; üstte "bakım modu açık" işareti çıkar.
- **Duyuru bandı** her sayfanın üstüne isteğe bağlı bağlantı ve bitiş tarihiyle kısa bir mesaj koyar.

## Yedek

**Site ayarları › Hesap & Yedek › Veritabanı Yedeği & İndir** bütün veritabanını (`site.db`) indirir. Fotoğraflar bunun içinde değildir: `uploads/` klasörünü ayrıca yedekleyin (`processed_images/` orijinallerden yeniden üretilebilir). Geri yüklemek için indirdiğiniz dosyayı sunucudaki `site.db`'nin yerine koyun.

Panel parolası da aynı sekmeden değiştirilir (en az 10 karakter). Giriş yapamıyorsanız README'deki [Parolayı unuttuysanız](../README.tr.md#parolayı-unuttuysanız) bölümüne bakın.

## Metinde kısa kodlar

Metin alanları Markdown ve şu kısa kodları kabul eder:

```text
{{ image(path="/uploads/fotograf.jpg", alt="Açıklama", caption="Fotoğrafın altındaki yazı") }}
{{ youtube(id="VIDEO_ID") }}
```

`image` için `path` zorunlu; `alt` ve `caption` isteğe bağlıdır. Tek ya da çift tırnak kullanılabilir; çift tırnak içindeki kesme işareti korunur (`caption="Ayşe'nin tezgâhı"`). YouTube videoları gizlilik odaklı `youtube-nocookie.com` adresinden gömülür.

HTML gösterilmeden önce temizlenir: betikler, olay işleyicileri ve `javascript:` bağlantıları kaldırılır, yalnız YouTube ve Vimeo gömmeleri kalır.

## Klavye kısayolları

| Tuşlar | İş |
| --- | --- |
| Ctrl/Cmd + K | Hızlı arama: sayfalar, çalışmalar, ayarlar |
| Ctrl/Cmd + S | Açık formu kaydet |
| Ctrl/Cmd + Shift + D | Koyu / açık panel |
| Ctrl/Cmd + [ | Sol menüyü daralt |
| Ctrl/Cmd + ] | Çalışma düzenleyicinin yan panelini aç / kapat |
| / | Medya kütüphanesinde ara |
| Esc | Pencereyi kapat |

## Komut satırı araçları

Site klasöründe `php scripts/<ad>.php` ile çalıştırın.

| Betik | Ne yapar |
| --- | --- |
| `reset-password.php <kullanıcı>` | Yeni panel parolası belirler (klavyeden okunur, en az 10 karakter) |
| `convert_all_images.php` | Bütün orijinallerin eksik AVIF/WebP sürümlerini üretir; cron'dan çalışabilir |
| `sync_media.php` | `uploads/` içine elle kopyalanmış fotoğrafları medya kütüphanesine ekler |
| `export_to_sql.php` | İçeriği MySQL'e taşımak için MySQL biçiminde `database.sql`'e yazar |
| `i18n_check.php [kod]` | Geliştiriciler için: dil dosyalarında eksik arayüz metinlerini listeler |

## Akışlar ve SEO

| Adres | İçerik |
| --- | --- |
| `/sitemap.xml` | Her dildeki bütün yayındaki sayfalar, dil karşılıklarıyla |
| `/rss.xml`, `/atom.xml` | Son çalışmaların akışları |
| `/robots.txt` | `/admin/` dışında her şeye izin verir, site haritasını gösterir |

Sayfalar Open Graph ve Schema.org verisi taşır. Bir sayfa paylaşıldığında görünen görsel **Site ayarları › Logo › Sosyal Medya Paylaşım Kapağı**'ndan ayarlanır; çalışmalar kendi kapaklarını kullanır.
