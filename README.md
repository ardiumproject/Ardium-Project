# Fırsat Merkezim İlan Toplayıcı

Firefox WebExtension eklentisi; açık sekmedeki görünür ilan kartlarından başlık, fiyat, açıklama, görsel, bağlantı, kaynak site ve kayıt zamanını kullanıcı komutuyla toplar. Kayıtlar yerel tarayıcı deposunda tutulur ve JSON/CSV olarak indirilebilir.

> Not: Eklenti yalnızca kullanıcının açtığı sayfadaki görünür içerikleri okur. Kullandığınız sitelerin kullanım şartlarına, robotik erişim ve veri kullanımı kurallarına uymalısınız.

## Kurulum ve çalıştırma

1. Firefox'ta `about:debugging#/runtime/this-firefox` adresine gidin.
2. **Load Temporary Add-on** / **Geçici Eklenti Yükle** düğmesine basın.
3. Bu klasördeki `manifest.json` dosyasını seçin.
4. Bir ilan listeleme sayfası açın, eklenti ikonuna tıklayın ve **İlanları Topla** düğmesini kullanın.

## Dosya yapısı

- `manifest.json`: Firefox eklenti izinleri, popup ve content script tanımı.
- `content/listingExtractor.js`: Açık sayfadaki ilan benzeri kartları tarar.
- `popup/`: Kullanıcı arayüzü, yerel kayıt ve dışa aktarma mantığı.
- `docs/reselling-tips.md`: Al-sat işi için pratik öneriler.

## Paketleme

Firefox'a gönderilecek zip için kök dizinden şunu çalıştırabilirsiniz:

```bash
zip -r firsat-merkezim-ilan-toplayici.zip manifest.json content popup docs README.md
```
