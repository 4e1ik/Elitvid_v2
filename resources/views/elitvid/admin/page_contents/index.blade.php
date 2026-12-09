@extends('layouts.elitvid.admin.admin')

{{-- Раздел «Страницы»: страницы сайта (шаблон в коде) и созданные в админке (спека 040) --}}
@section('admin_content')
    @php $authRole = auth()->user()->role ?? null; @endphp
    <!-- start: Content -->
    <div id="content">
        <div class="panel box-shadow-none content-header">
            <div class="panel-body">
                <div class="col-md-12">
                    <h3 class="animated fadeInLeft">Страницы</h3>
                    <p class="animated fadeInDown">
                        Шапка, картинка меню, мета-теги, описание и галерея страниц сайта
                    </p>
                </div>
                @if ($authRole !== \App\Enums\UserRole::Viewer)
                    <ul class="nav navbar-nav">
                        <a href="{{ route('static_pages.create') }}">
                            <button class="btn btn-3d btn-sm btn-success">
                                <span class="fa fa-plus"></span> Создать новую страницу
                            </button>
                        </a>
                    </ul>
                @endif
            </div>
        </div>
        <div class="col-md-12 top-20 padding-0">
            <div class="col-md-12">
                <div class="panel">
                    <div class="panel-heading"><h3>Список страниц</h3></div>
                    <div class="panel-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Страница</th>
                                        <th>Тип</th>
                                        <th>Мета-теги</th>
                                        <th>Описание</th>
                                        <th>Галерея</th>
                                        <th style="text-align: center; width: 120px;">Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pageContents as $pageData)
                                        <tr>
                                            <td class="admin-table-cell-truncate admin-table-cell-truncate--medium" title="{{ $pageData->name }} — {{ $pageData->page }}">
                                                <strong>{{ Str::limit($pageData->name, 40) }}</strong>
                                                <br>
                                                <small class="text-muted">{{ Str::limit($pageData->page, 30) }}</small>
                                            </td>
                                            <td>Страница сайта</td>
                                            <td>
                                                @if(!empty($pageData->meta_title))
                                                    <span class="text-success">✓ Заполнено</span>
                                                @else
                                                    <span class="text-muted">— Не заполнено</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(!empty($pageData->category_description))
                                                    <span class="text-success">✓ Заполнено</span>
                                                @else
                                                    <span class="text-muted">— Не заполнено</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($pageData->gallery)
                                                    <span class="text-success">✓ Настроена</span>
                                                @else
                                                    <span class="text-muted">— Не настроена</span>
                                                @endif
                                            </td>
                                            <td style="text-align: center;">
                                                <a href="{{ route('admin_page_contents.edit', $pageData) }}" class="btn btn-3d btn-sm btn-primary" title="Редактировать">
                                                    <span class="fa fa-pencil"></span>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    @foreach($staticPages as $staticPage)
                                        <tr>
                                            <td class="admin-table-cell-truncate admin-table-cell-truncate--medium" title="{{ strip_tags($staticPage->title ?? '') }} — {{ $staticPage->slug }}">
                                                <strong>{{ Str::limit(Str::squish(strip_tags($staticPage->title ?? 'Не указан')), 40) }}</strong>
                                                @unless($staticPage->active)
                                                    <span class="label label-danger">Неактивна</span>
                                                @endunless
                                                <br>
                                                <small class="text-muted">{{ Str::limit($staticPage->slug, 30) }}</small>
                                            </td>
                                            <td>Создана в админке</td>
                                            <td>
                                                @if(!empty($staticPage->meta_title))
                                                    <span class="text-success">✓ Заполнено</span>
                                                @else
                                                    <span class="text-muted">— Не заполнено</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(!empty($staticPage->content))
                                                    <span class="text-success">✓ Заполнено</span>
                                                @else
                                                    <span class="text-muted">— Не заполнено</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($staticPage->gallery)
                                                    <span class="text-success">✓ Настроена</span>
                                                @else
                                                    <span class="text-muted">— Не настроена</span>
                                                @endif
                                            </td>
                                            <td style="text-align: center; white-space: nowrap;">
                                                <a href="{{ route('static_pages.edit', ['static_page' => $staticPage]) }}" class="btn btn-3d btn-sm btn-primary" title="Редактировать" style="margin-right: 5px;">
                                                    <span class="fa fa-pencil"></span>
                                                </a>
                                                @if ($authRole === \App\Enums\UserRole::Admin)
                                                    <form action="{{ route('static_pages.destroy', ['static_page' => $staticPage]) }}" method="post" style="display: inline-block; margin: 0; vertical-align: top;" onsubmit="return confirm('Вы уверены, что хотите удалить эту страницу?');">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button type="submit" class="btn btn-3d btn-sm btn-danger" title="Удалить">
                                                            <span class="fa fa-trash"></span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end: content -->
@endsection
