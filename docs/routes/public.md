# Публичные маршруты и API

Часть реестра [../routes.md](../routes.md). Сверяет `tests/Feature/RouteRegistryTest.php`.

| Метод | Адрес | Имя | Обработчик | Доступ |
|-------|-------|-----|------------|--------|
| `GET` | `/` | home | `MainController@index` | все |
| `GET` | `/api/user` | — | замыкание в `routes/` | все |
| `GET` | `/blog` | blog_posts | `MainController@blog_posts` | все |
| `GET` | `/blog/post/{slug}` | show_blog_post | `MainController@show_blog_post` | все |
| `GET` | `/cart` | cart.show | `CartController@show` | все |
| `POST` | `/cart/clear` | cart.clear | `CartController@clear` | все |
| `POST` | `/cart/items` | cart.add | `CartController@add` | все |
| `POST` | `/cart/items/{product}` | cart.update | `CartController@update` | все |
| `POST` | `/cart/order` | cart.place | `CartController@place` | все |
| `GET` | `/dekorativnye-elementy-polistouna` | decorations | `MainController@decorations` | все |
| `GET` | `/napravleniya` | directions | `MainController@directions` | все |
| `GET` | `/napravleniya/bollardy-ograzhdeniya` | bollards_and_fencing | `BollardsAndFencingController@bollards_and_fencing` | все |
| `GET` | `/napravleniya/kashpo` | pots | `PotController@pots` | все |
| `GET` | `/napravleniya/kashpo/kruglye` | round_pots | `PotController@round_pots` | все |
| `ANY` | `/napravleniya/kashpo/kvadratnye` | — | 301-редирект | все |
| `GET` | `/napravleniya/kashpo/kvadratnye-i-pryamougolnye` | square_rectangular_pots | `PotController@square_rectangular_pots` | все |
| `ANY` | `/napravleniya/kashpo/kvadratnye/{slug}` | — | 301-редирект | все |
| `ANY` | `/napravleniya/kashpo/pryamougolnye` | — | 301-редирект | все |
| `ANY` | `/napravleniya/kashpo/pryamougolnye/{slug}` | — | 301-редирект | все |
| `GET` | `/napravleniya/kashpo/{collection}/{slug}` | show_pot_product | `PotController@show_pot_product` | все |
| `GET` | `/napravleniya/sbornye-klumby` | flowerbeds | `MainController@flowerbeds` | все |
| `GET` | `/napravleniya/rasteniya` | plants | `PlantController@index` | все |
| `GET` | `/napravleniya/cvety` | flowers | `FlowerController@index` | все |
| `GET` | `/napravleniya/skami` | benches | `BenchController@benches` | все |
| `GET` | `/napravleniya/skami/lines` | lines_benches | `BenchController@lines_benches` | все |
| `GET` | `/napravleniya/skami/solo` | solo_benches | `BenchController@solo_benches` | все |
| `GET` | `/napravleniya/skami/stones` | stones_benches | `BenchController@stones_benches` | все |
| `ANY` | `/napravleniya/skami/street-furniture` | street_furniture_benches | 301-редирект | все |
| `GET` | `/napravleniya/skami/street-furniture/{slug}` | street_furniture_product | `BenchController@street_furniture_product` | все |
| `GET` | `/napravleniya/skami/verona` | verona_benches | `BenchController@verona_benches` | все |
| `GET` | `/napravleniya/skami/{collection}/{slug}` | show_bench_product | `BenchController@show_bench_product` | все |
| `GET` | `/napravleniya/urny` | urns | `UrnController@urns` | все |
| `GET` | `/napravleniya/urny/{slug}` | show_urn_product | `UrnController@show_urn_product` | все |
| `GET` | `/napravleniya/{slug}` | static_page | `StaticPagesController@index` | все |
| `POST` | `/send_mail` | send_mail | `MailController@send` | все |
| `GET` | `/sitemap.xml` | index | `SitemapController@index` — только HTML-страницы, без файлов (спека 035) | все |
| `GET` | `/storage/files/{filename}` | mail_attachment.show | `MailAttachmentController@show` | все |
| `GET` | `/thank_you` | thank-you | замыкание в `routes/` | все |
