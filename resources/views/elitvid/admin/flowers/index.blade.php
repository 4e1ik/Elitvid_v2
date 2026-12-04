@extends('layouts.elitvid.admin.admin')

@section('admin_content')
    <div id="content">
        <div class="panel box-shadow-none content-header">
            <div class="panel-body">
                <div class="col-md-12">
                    <h3 class="animated fadeInLeft">Цветы</h3>
                    <p class="animated fadeInDown">Список на странице «Цветы»: по 10 на странице, в порядке добавления.</p>
                </div>
                <ul class="nav navbar-nav">
                    <a href="{{ route('admin_flowers.create') }}">
                        <button class="btn btn-3d btn-sm btn-success">
                            <span class="fa fa-plus"></span> Добавить цветок
                        </button>
                    </a>
                </ul>
            </div>
        </div>
        <div class="col-md-12 top-20 padding-0">
            <div class="col-md-12">
                <div class="panel">
                    <div class="panel-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <div class="responsive-table">
                            <table class="table table-striped table-bordered" width="100%">
                                <thead>
                                <tr>
                                    <th style="width: 90px;">Фото</th>
                                    <th>Название</th>
                                    <th>Размер</th>
                                    <th>Артикул</th>
                                    <th>Включено</th>
                                    <th style="text-align: center; width: 120px;">Действия</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($flowers as $flower)
                                    @php($image = $flower->product->mainImage())
                                    <tr>
                                        <td>
                                            @if($image)
                                                <img src="{{ asset('storage/' . str_replace('public/', '', $image->image)) }}" alt="" style="max-width: 70px; max-height: 70px;">
                                            @endif
                                        </td>
                                        <td>{{ $flower->product->name }}</td>
                                        <td>{{ $flower->size ?? '—' }}</td>
                                        <td>{{ $flower->product->article }}</td>
                                        <td>
                                            @if($flower->product->active)
                                                <span class="label label-success">Да</span>
                                            @else
                                                <span class="label label-default">Нет</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center; white-space: nowrap;">
                                            <a href="{{ route('admin_flowers.edit', $flower) }}" class="btn btn-3d btn-sm btn-primary" title="Изменить" style="margin-right: 5px;">
                                                <span class="fa fa-pencil"></span>
                                            </a>
                                            <form action="{{ route('admin_flowers.destroy', $flower) }}" method="post" style="display: inline-block; margin: 0; vertical-align: top;"
                                                  onsubmit="return confirm('Удалить цветок?');">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="btn btn-3d btn-sm btn-danger" title="Удалить">
                                                    <span class="fa fa-trash"></span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6">Цветов пока нет.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
