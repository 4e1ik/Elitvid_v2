# Data Model: 040-admin-pages-merge

## page_contents (миграция `add_header_fields_to_page_contents`)
| Колонка | Тип | Примечание |
|---|---|---|
| title | text, null | H1, HTML разрешён |
| subtitle | text, null | подзаголовок, HTML разрешён |
| menu_name | string(255), null | подпись плитки |

down — удалить три колонки.

## images (без изменений схемы)
Новые записи с `imageable_type = App\Models\PageContent`:
- `main_image = true` — фото шапки, не больше одной на страницу (старая удаляется при замене).
- `menu_image = true` — картинка плитки, не больше одной.

## Модели
- `PageContent`: `fillable` + `title`, `subtitle`, `menu_name`; трейт `HasPageImages`.
- `StaticPage`: трейт `HasPageImages` (свой `images()` переезжает в трейт).
- `HasPageImages`: `images()` morphMany; `mainImage(): ?Image`, `menuImage(): ?Image` — по флагу, из загруженной связи; URL только если `fileExists()`, иначе `null` (тогда Blade берёт значение по умолчанию).

## DTO
`App\DTO\PageContentData`: metaTitle, metaDescription, categoryDescription, galleryActive, galleryImages, galleryDescriptions, title, subtitle, menuName, mainImage (?UploadedFile), mainImageDescription, menuImage (?UploadedFile), menuImageDescription.

## Валидация (UpdatePageContentRequest)
- title, subtitle: nullable|string|max:5000; menu_name: nullable|string|max:255.
- main_image, menu_image: nullable + `UploadedImageRule` (как у статических страниц: jpeg/jpg/png/webp, ≤ 10 МБ).
- *_image_description: nullable|string|max:5000.
