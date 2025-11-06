# Frequency Healing

Frekans terapisi için yaptığım bir web uygulaması. Mobilde APK gibi kullanılabiliyor, offline da çalışıyor.

## Ne İşe Yarar?

Çeşitli hastalıklar için frekans sesleri var. Bunları dinleyerek terapi yapabiliyorsun. Kare dalga frekanslar kullanılıyor.

## Özellikler

- Hastalık listesi var, arayabiliyorsun
- Her hastalık için birden fazla ses dosyası var
- Ses oynatıcıyla ileri geri yapabiliyorsun
- Mobilde çok iyi çalışıyor
- Ana ekrana ekleyince APK gibi oluyor
- İnternet olmasa bile çalışıyor (cache sayesinde)
- Türkçe ve İngilizce var




## Nasıl Kullanılır?

1. Ana sayfadan "Hastalıklara Göz At" butonuna tıkla
2. Hastalık listesinden birini seç
3. Ses dosyalarından birine tıkla, çalmaya başlar
4. Alt kısımda oynatıcı var, oradan kontrol edebilirsin
5. Tam ekran için oynatıcıya tıkla

### Mobilde Kullanım

Telefonda aç, tarayıcı menüsünden "Ana Ekrana Ekle" de. Sonra normal uygulama gibi açılır.

## Klasörler

- `assets/audio/` - Ses dosyaları burada
- `config/` - Ayarlar
- `database/` - SQLite veritabanı (otomatik oluşur)
- `includes/` - PHP dosyaları
- `languages/` - Dil dosyaları

## Veritabanı

SQLite kullanıyor. İlk açılışta otomatik oluşur. Manuel bir şey yapmaya gerek yok.

Tablolar:
- `diseases` - Hastalıklar
- `audio_files` - Ses dosyaları bilgileri

## Diller

Türkçe ve İngilizce var. Ayarlar sayfasından değiştirebilirsin. Cookie'de saklanıyor.

## Offline Çalışma

Service Worker var, cache yapıyor. İlk açılıştan sonra internet olmasa bile çalışır. Ses dosyaları da cache'leniyor.


## Notlar

- Mobil için optimize edildi, desktop'ta da çalışır ama mobil öncelikli
- Sesler genelde 3 dakika
- Kare dalga frekanslar kullanılıyor
- Versiyon: 1.0.0
