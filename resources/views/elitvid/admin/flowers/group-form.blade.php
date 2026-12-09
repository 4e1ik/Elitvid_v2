@extends('layouts.elitvid.admin.admin')

@section('admin_content')
    <div id="content">
        <div class="panel box-shadow-none content-header">
            <div class="panel-body">
                <div class="col-md-12">
                    <h3 class="animated fadeInLeft">{{ $group ? 'Изменение группы' : 'Новая группа' }}</h3>
                    <p class="animated fadeInDown"><a href="{{ route('admin_flowers.index') }}">← Вернуться к списку</a></p>
                </div>
            </div>
        </div>
        <form action="{{ $group ? route('admin_flower_groups.update', $group) : route('admin_flower_groups.store') }}" method="post">
            @csrf
            @if($group)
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
                                <label for="name">Название (видно только в админке)</label>
                                <input class="form-control" type="text" id="name" name="name" maxlength="255" required
                                       value="{{ old('name', $group?->name) }}">
                                @error('name')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-3d btn-success">Сохранить</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
