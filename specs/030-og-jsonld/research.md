# Research: 030

- **Где BreadcrumbList** — Decision: внутри видов крошек. Rationale: разметка обязана соответствовать видимым крошкам (правило Google); маршруты с определением, но без видимых крошек, её не получают. Alternatives: в макете по `Breadcrumbs::has()` — дал бы разметку без видимых крошек.
- **Телефоны Organization** — Decision: `contactPoint` на каждый номер (`contactType: sales`, `areaServed` RU/BY). Rationale: рекомендованная форма для нескольких номеров.
- **Логотип** — Decision: `logo.svg`. Rationale: SVG индексируется Google Images; растрового логотипа на сайте нет.
- **Экранирование** — Decision: `JSON_HEX_TAG`. Rationale: `</script>` в тексте из админки не закроет тег.
