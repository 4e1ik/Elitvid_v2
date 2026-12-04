@extends('layouts.elitvid.admin.admin')

@section('admin_content')
    <div id="content">
        <div class="panel box-shadow-none content-header">
            <div class="panel-body">
                <div class="col-md-12">
                    <h3 class="animated fadeInLeft">Растения</h3>
                    <p class="animated fadeInDown">Список на странице «Растения»: по 10 на странице, в порядке добавления.</p>
                </div>
                <ul class="nav navbar-nav">
                    <a href="{{ route('admin_plants.create') }}">
                        <button class="btn btn-3d btn-sm btn-success">
                            <span class="fa fa-plus"></span> Добавить растение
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
                                    <th>L × W × H, см</th>
                                    <th>Артикул</th>
                                    <th>Включено</th>
                                    <th style="text-align: center; width: 120px;">Действия</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($plants as $plant)
                                    @php($image = $plant->product->mainImage())
                                    <tr>
                                        <td>
                                            @if($image)
                                                <img src="{{ asset('storage/' . str_replace('public/', '', $image->image)) }}" alt="" style="max-width: 70px; max-height: 70px;">
                                            @endif
                                        </td>
                                        <td>{{ $plant->product->name }}</td>
                                        <td>{{ $plant->length ?? '—' }} × {{ $plant->width ?? '—' }} × {{ $plant->height ?? '—' }}</td>
                                        <td>{{ $plant->product->article }}</td>
                                        <td>
                                            @if($plant->product->active)
                                                <span class="label label-success">Да</span>
                                            @else
                                                <span class="label label-default">Нет</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center; white-space: nowrap;">
                                            <a href="{{ route('admin_plants.edit', $plant) }}" class="btn btn-3d btn-sm btn-primary" title="Изменить" style="margin-right: 5px;">
                                                <span class="fa fa-pencil"></span>
                                            </a>
                                            <form action="{{ route('admin_plants.destroy', $plant) }}" method="post" style="display: inline-block; margin: 0; vertical-align: top;"
                                                  onsubmit="return confirm('Удалить растение?');">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="btn btn-3d btn-sm btn-danger" title="Удалить">
                                                    <span class="fa fa-trash"></span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6">Растений пока нет.</td></tr>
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
