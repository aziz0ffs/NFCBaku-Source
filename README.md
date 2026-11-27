# NFC Baku — lokal Docker

Mənbə: `/home/anonym/Desktop/0dan linkstack/linkstack/linkstack/`.
Bu qovluqdakı `app/` onun ayrıca nüsxəsidir: SQLite bazası, `.env` (eyni APP_KEY), şəkillər və mövzular köçürülüb. Orijinal `linkstack-local` servisi və 8090 portu dəyişdirilməyib. Docker nüsxəsində edilən dəyişikliklər orijinala avtomatik ötürülmür.

Rəsmi `linkstackorg/linkstack` imicindən istifadə olunur; mövcud, fərdiləşdirilmiş tətbiq `/htdocs` üzərinə bind-mount edilir. Yalnız `127.0.0.1:8091` HTTP açıqdır; internetə çıxarmaq və HTTPS üçün ayrıca təhlükəsiz reverse proxy lazımdır. Docker bridge şəbəkəsi bu hostda veth xətası verdiyi üçün `network_mode: host` seçilib; Apache özü yalnız loopback-ə bağlanır. Konteyner host istifadəçisi UID 1000 olaraq işləyir; bu quraşdırma həmin UID-ə bağlıdır.

İşə salmaq / yenidən qurmaq:

    cd '/home/anonym/Desktop/NFCBaku_Docker'
    docker build --network host -t nfcbaku-linkstack:local .
    docker compose up -d --no-build
    docker compose ps

Aç: http://127.0.0.1:8091/

Dayandırmaq: `docker compose down`
Loglar: `docker compose logs --tail=100`

Yedəkləmədən əvvəl `docker compose down` edin və `app/` qovluğunu tam götürün: SQLite bazası, `.env` və yüklənmiş media birlikdə lazımdır. Bu qovluğu və xüsusən `.env`/SQLite bazasını Git-ə və ya ictimai imicə daxil etməyin (`.dockerignore` build kontekstindən çıxarır). Test üçün giriş parolu tələb olunduğundan autentifikasiya və fayl yükləmə sınağı aparılmayıb.
