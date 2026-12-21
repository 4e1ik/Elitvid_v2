@extends('layouts.elitvid.admin.admin')

@section('admin_content')
    @php($image = $plant?->product->mainImage())
    <div id="content">
        <div class="panel box-shadow-none content-header">
            <div class="panel-body">
                <div class="col-md-12">
                    <h3 class="animated fadeInLeft">{{ $plant ? 'Изменение растения' : 'Новое растение' }}</h3>
                    <p class="animated fadeInDown"><a href="{{ route('admin_plants.index') }}">← Вернуться к списку</a></p>
                </div>
            </div>
        </div>
        <form action="{{ $plant ? route('admin_plants.update', $plant) : route('admin_plants.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            @if($plant)
                @method('PUT')
            @endif
            <div class="col-md-12 top-20 padding-0">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-body">
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            <div class="form-group">
                                <label for="name">Название</label>
                                <input class="form-control" type="text" id="name" name="name" maxlength="255" required
                                       value="{{ old('name', $plant?->product->name) }}">
                                @error('name')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="row">
                                @foreach(['length' => 'L, см', 'width' => 'W, см', 'height' => 'H, см'] as $field => $label)
                                    <div class="col-md-4 form-group">
                                        <label for="{{ $field }}">{{ $label }}</label>
                                        <input class="form-control" type="number" min="1" max="9999" step="1" id="{{ $field }}" name="{{ $field }}"
                                               value="{{ old($field, $plant?->$field) }}">
                                        @error($field)<div class="text-danger">{{ $message }}</div>@enderror
                                    </div>
                                @endforeach
                            </div>
                            <div class="form-group">
                                <label for="price">Цена (необязательно)</label>
                                <input class="form-control" type="text" id="price" name="price" maxlength="100"
                                       placeholder="например, от 1 200 BYN"
                                       value="{{ old('price', $plant?->price) }}">
                                @error('price')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="article">Артикул</label>
                                <input class="form-control" type="text" id="article" name="article" maxlength="50"
                                       value="{{ old('article', $plant?->product->article) }}">
                                @error('article')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="image">Фото{{ $plant ? ' (новое заменит текущее)' : '' }}</label>
                                @if($image)
                                    <div style="margin-bottom: 10px;">
                                        <img src="{{ asset('storage/' . str_replace('public/', '', $image->image)) }}" alt="Текущее фото" style="max-height: 200px;">
                                    </div>
                                @endif
                                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" @unless($plant) required @endunless>
                                <small class="text-muted">jpeg, png или webp, до 10 МБ</small>
                                <div class="alert" style="margin-top: 10px; margin-bottom: 0; padding: 10px; font-size: 13px; background-color: #ff9800; color: #fff; border-color: #ff9800;">
                                    <span class="fa fa-info-circle"></span>
                                    <strong>Рекомендуемый размер:</strong> 1280x1920 пикселей
                                </div>
                                @error('image')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <input type="hidden" name="active" value="0">
                                <label>
                                    <input type="checkbox" name="active" value="1" @checked(old('active', $plant?->product->active ?? true))>
                                    Включено (показывать на сайте)
                                </label>
                            </div>
                            <button type="submit" class="btn btn-3d btn-success">Сохранить</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
