# Админка и вход

Часть реестра [../routes.md](../routes.md). Сверяет `tests/Feature/RouteRegistryTest.php`.

| Метод | Адрес | Имя | Обработчик | Доступ |
|-------|-------|-----|------------|--------|
| `GET` | `/admin` | admin | `Admin\AdminController@index` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/benches/benches_lines` | admin_benches_lines | `Admin\BenchController@lines` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/benches/benches_solo` | admin_benches_solo | `Admin\BenchController@solo` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/benches/benches_stones` | admin_benches_stones | `Admin\BenchController@stones` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/benches/benches_street_furniture` | admin_benches_street_furniture | `Admin\BenchController@street_furniture` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/benches/benches_verona` | admin_benches_verona | `Admin\BenchController@verona` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/blog` | admin_blog | `Admin\BlogController@index` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/blogs` | blogs.index | `Admin\BlogController@index` | auth; роли: admin, manager, viewer |
| `POST` | `/admin/blogs` | blogs.store | `Admin\BlogController@store` | auth; роли: admin, manager, viewer; кроме: viewer |
| `GET` | `/admin/blogs/create` | blogs.create | `Admin\BlogController@create` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/blogs/{blog}` | blogs.show | `Admin\BlogController@show` | auth; роли: admin, manager, viewer |
| `PUT|PATCH` | `/admin/blogs/{blog}` | blogs.update | `Admin\BlogController@update` | auth; роли: admin, manager, viewer; кроме: viewer |
| `DELETE` | `/admin/blogs/{blog}` | blogs.destroy | `Admin\BlogController@destroy` | auth; роли: admin, manager, viewer; роли: admin |
| `GET` | `/admin/blogs/{blog}/edit` | blogs.edit | `Admin\BlogController@edit` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/create/{route}` | create | `Admin\AdminController@create` | auth; роли: admin, manager, viewer |
| `DELETE` | `/admin/images/{image}/delete` | images.destroy | `Admin\ImageController@destroy` | auth; роли: admin, manager, viewer; роли: admin |
| `PUT` | `/admin/images/{image}/update` | images.update | `Admin\ImageController@update` | auth; роли: admin, manager, viewer; кроме: viewer |
| `GET` | `/admin/mails` | admin_mails.index | `Admin\MailController@index` | auth; роли: admin, manager, viewer; роли: admin, manager |
| `GET` | `/admin/mails/{mail}/file` | admin_mails.file | `Admin\MailController@file` | auth; роли: admin, manager, viewer; роли: admin, manager |
| `GET` | `/admin/orders` | admin_orders.index | `Admin\OrderController@index` | auth; роли: admin, manager, viewer; роли: admin, manager |
| `GET` | `/admin/orders/export` | admin_orders.export | `Admin\OrderController@export` | auth; роли: admin, manager, viewer; роли: admin, manager |
| `GET` | `/admin/page-contents` | admin_page_contents.index | `Admin\PageContentController@index` | auth; роли: admin, manager, viewer |
| `PUT` | `/admin/page-contents/{pageContent}` | admin_page_contents.update | `Admin\PageContentController@update` | auth; роли: admin, manager, viewer; кроме: viewer |
| `GET` | `/admin/page-contents/{pageContent}/edit` | admin_page_contents.edit | `Admin\PageContentController@edit` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/pots/round_pots` | admin_round_pots | `Admin\PotController@round_pots` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/pots/square_rectangular_pots` | admin_square_rectangular_pots | `Admin\PotController@square_rectangular_pots` | auth; роли: admin, manager, viewer |
| `POST` | `/admin/products` | products.store | `Admin\ProductController@store` | auth; роли: admin, manager, viewer; кроме: viewer |
| `PUT` | `/admin/products/{product}` | products.update | `Admin\ProductController@update` | auth; роли: admin, manager, viewer; кроме: viewer |
| `DELETE` | `/admin/products/{product}` | products.destroy | `Admin\ProductController@destroy` | auth; роли: admin, manager, viewer; роли: admin |
| `GET` | `/admin/products/{product}/edit` | products.edit | `Admin\ProductController@edit` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/static_images/{page}` | admin_static_images | `Admin\AdminController@static_images` | auth; роли: admin, manager, viewer |
| `PUT` | `/admin/static_images/{static_image}/update` | static_images.update | `Admin\StaticImagesController@update` | auth; роли: admin, manager, viewer; кроме: viewer |
| `GET` | `/admin/static_pages` | static_pages.index | `Admin\StaticPageController@index` | auth; роли: admin, manager, viewer |
| `POST` | `/admin/static_pages` | static_pages.store | `Admin\StaticPageController@store` | auth; роли: admin, manager, viewer; кроме: viewer |
| `GET` | `/admin/static_pages/create` | static_pages.create | `Admin\StaticPageController@create` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/static_pages/{static_page}` | static_pages.show | `Admin\StaticPageController@show` | auth; роли: admin, manager, viewer |
| `PUT|PATCH` | `/admin/static_pages/{static_page}` | static_pages.update | `Admin\StaticPageController@update` | auth; роли: admin, manager, viewer; кроме: viewer |
| `DELETE` | `/admin/static_pages/{static_page}` | static_pages.destroy | `Admin\StaticPageController@destroy` | auth; роли: admin, manager, viewer; роли: admin |
| `GET` | `/admin/static_pages/{static_page}/edit` | static_pages.edit | `Admin\StaticPageController@edit` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/urns` | admin_urns | `Admin\UrnController@index` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/plants` | admin_plants.index | `Admin\PlantController@index` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/plants/create` | admin_plants.create | `Admin\PlantController@create` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/plants/{plant}/edit` | admin_plants.edit | `Admin\PlantController@edit` | auth; роли: admin, manager, viewer |
| `POST` | `/admin/plants` | admin_plants.store | `Admin\PlantController@store` | auth; роли: admin, manager, viewer; кроме: viewer |
| `PUT` | `/admin/plants/{plant}` | admin_plants.update | `Admin\PlantController@update` | auth; роли: admin, manager, viewer; кроме: viewer |
| `DELETE` | `/admin/plants/{plant}` | admin_plants.destroy | `Admin\PlantController@destroy` | auth; роли: admin, manager, viewer; роли: admin |
| `GET` | `/admin/flowers` | admin_flowers.index | `Admin\FlowerController@index` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/flowers/create` | admin_flowers.create | `Admin\FlowerController@create` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/flowers/{flower}/edit` | admin_flowers.edit | `Admin\FlowerController@edit` | auth; роли: admin, manager, viewer |
| `POST` | `/admin/flowers` | admin_flowers.store | `Admin\FlowerController@store` | auth; роли: admin, manager, viewer; кроме: viewer |
| `PUT` | `/admin/flowers/{flower}` | admin_flowers.update | `Admin\FlowerController@update` | auth; роли: admin, manager, viewer; кроме: viewer |
| `DELETE` | `/admin/flowers/{flower}` | admin_flowers.destroy | `Admin\FlowerController@destroy` | auth; роли: admin, manager, viewer; роли: admin |
| `GET` | `/admin/flower-groups/create` | admin_flower_groups.create | `Admin\FlowerGroupController@create` | auth; роли: admin, manager, viewer |
| `GET` | `/admin/flower-groups/{flowerGroup}/edit` | admin_flower_groups.edit | `Admin\FlowerGroupController@edit` | auth; роли: admin, manager, viewer |
| `POST` | `/admin/flower-groups` | admin_flower_groups.store | `Admin\FlowerGroupController@store` | auth; роли: admin, manager, viewer; кроме: viewer |
| `PUT` | `/admin/flower-groups/{flowerGroup}` | admin_flower_groups.update | `Admin\FlowerGroupController@update` | auth; роли: admin, manager, viewer; кроме: viewer |
| `DELETE` | `/admin/flower-groups/{flowerGroup}` | admin_flower_groups.destroy | `Admin\FlowerGroupController@destroy` | auth; роли: admin, manager, viewer; роли: admin |
| `GET` | `/admin/users` | users.index | `Admin\UserController@index` | auth; роли: admin, manager, viewer; роли: admin |
| `POST` | `/admin/users` | users.store | `Admin\UserController@store` | auth; роли: admin, manager, viewer; роли: admin |
| `GET` | `/admin/users/create` | users.create | `Admin\UserController@create` | auth; роли: admin, manager, viewer; роли: admin |
| `PUT|PATCH` | `/admin/users/{user}` | users.update | `Admin\UserController@update` | auth; роли: admin, manager, viewer; роли: admin |
| `DELETE` | `/admin/users/{user}` | users.destroy | `Admin\UserController@destroy` | auth; роли: admin, manager, viewer; роли: admin |
| `GET` | `/admin/users/{user}/edit` | users.edit | `Admin\UserController@edit` | auth; роли: admin, manager, viewer; роли: admin |
| `GET` | `/login` | login | `Admin\Auth\LoginController@index` | все |
| `POST` | `/login` | — | `Admin\Auth\LoginController@login` | все |
| `GET` | `/logout` | logout | `Admin\Auth\LoginController@logout` | все |
