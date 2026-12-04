<?php

use App\Models\Blog;
use Tabuna\Breadcrumbs\Breadcrumbs;
use Tabuna\Breadcrumbs\Trail;

Breadcrumbs::for('home', fn (Trail $trail) => $trail->push('Главная', route('home'))
);

Breadcrumbs::for('directions', fn (Trail $trail) => $trail->parent('home')->push('Каталог', route('directions'))
);

Breadcrumbs::for('decorations', fn (Trail $trail) => $trail->parent('home')->push('Декоративные элементы', route('decorations'))
);

Breadcrumbs::for('bollards_and_fencing', fn (Trail $trail) => $trail->parent('directions')->push('Болларды и ограждения', route('bollards_and_fencing'))
);

Breadcrumbs::for('facade_stucco_molding_and_panels', fn (Trail $trail) => $trail->parent('directions')->push('Фасадная лепнина и панели', route('facade_stucco_molding_and_panels'))
);

Breadcrumbs::for('parklets_and_canopies', fn (Trail $trail) => $trail->parent('directions')->push('Парклеты, навесы', route('parklets_and_canopies'))
);

Breadcrumbs::for('pillars_and_covers', fn (Trail $trail) => $trail->parent('directions')->push('Парклеты, навесы', route('pillars_and_covers'))
);

Breadcrumbs::for('rotundas_and_colonnades', fn (Trail $trail) => $trail->parent('directions')->push('Ротонды и коллонады', route('rotundas_and_colonnades'))
);

Breadcrumbs::for('small_architectural_forms', fn (Trail $trail) => $trail->parent('directions')->push('Малые архитектурные формы', route('small_architectural_forms'))
);

Breadcrumbs::for('benches', fn (Trail $trail) => $trail->parent('directions')->push('Скамьи из камня', route('benches'))
);

Breadcrumbs::for('verona_benches', fn (Trail $trail) => $trail->parent('benches')->push('Коллекция Verona', route('verona_benches'))
);

Breadcrumbs::for('street_furniture_benches', fn (Trail $trail) => $trail->parent('benches')->push('Коллекция Street Furniture', route('street_furniture_benches'))
);

Breadcrumbs::for('solo_benches', fn (Trail $trail) => $trail->parent('benches')->push('Коллекция Solo', route('solo_benches'))
);

Breadcrumbs::for('lines_benches', fn (Trail $trail) => $trail->parent('benches')->push('Коллекция Lines', route('lines_benches'))
);

Breadcrumbs::for('stones_benches', fn (Trail $trail) => $trail->parent('benches')->push('Коллекция Stones', route('stones_benches'))
);

Breadcrumbs::for('blog_posts', fn (Trail $trail) => $trail->parent('home')->push('Новости', route('blog_posts'))
);

Breadcrumbs::for('show_blog_post', fn (Trail $trail, string $slug) => $trail->parent('blog_posts')->push(
    Blog::where('slug', $slug)->first()?->title ?? 'Статья',
    route('show_blog_post', ['slug' => $slug])
)
);

Breadcrumbs::for('pots', fn (Trail $trail) => $trail->parent('directions')->push('Вазоны и кашпо', route('pots'))
);

Breadcrumbs::for('square_rectangular_pots', fn (Trail $trail) => $trail->parent('pots')->push('Квадратные и прямоугольные кашпо', route('square_rectangular_pots'))
);

Breadcrumbs::for('round_pots', fn (Trail $trail) => $trail->parent('pots')->push('Круглые кашпо', route('round_pots'))
);

Breadcrumbs::for('urns', fn (Trail $trail) => $trail->parent('directions')->push('Урны', route('urns'))
);

Breadcrumbs::for('flowerbeds', fn (Trail $trail) => $trail->parent('directions')->push('Сборные клумбы', route('flowerbeds'))
);

Breadcrumbs::for('plants', fn (Trail $trail) => $trail->parent('directions')->push('Растения', route('plants'))
);

Breadcrumbs::for('flowers', fn (Trail $trail) => $trail->parent('directions')->push('Цветы', route('flowers'))
);
