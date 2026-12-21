@extends('layouts.elitvid.admin.admin')

@section('admin_content')
    <div id="content">
        <div class="panel box-shadow-none content-header">
            <h1>Страница создания {{ ['pot' => 'кашпо', 'urn' => 'урны', 'bench' => 'скамейки'][$productType] }}</h1>
        </div>
        <form action="{{ route('products.store')}}" enctype="multipart/form-data" method="post">
            @csrf
            <input type="hidden" name="product_type" value="{{ $productType }}">
            
            <div class="col-md-12 padding-0">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-body">
                            <h3>Картинка{{ in_array($productType, ['pot', 'urn'], true) ? 'и' : '' }}</h3>
                            <div class="alert" style="margin-bottom: 15px; padding: 10px; font-size: 13px; background-color: #ff9800; color: #fff; border-color: #ff9800;">
                                <span class="fa fa-info-circle"></span>
                                <strong>Рекомендуемый размер:</strong> 1200x900 пикселей
                            </div>
                            <div class="col-md-12" style="margin-bottom: 20px;">
                                <label style="display: flex; justify-content: center; align-items: center; padding: 20px; border: 2px dashed #ddd; border-radius: 5px; cursor: pointer; background: #fafafa;"
                                       for="images" class="dropzone dz-clickable">
                                    <span>Переместите {{ in_array($productType, ['pot', 'urn'], true) ? 'файлы' : 'файл' }} сюда для загрузки</span>
                                </label>
                                <input style="display: none" id="images" type="file" name="image[]"
                                       @if(in_array($productType, ['pot', 'urn'], true)) multiple="multiple" @endif accept="image/*">
                            </div>
                            @error('image')
                            <div class="text-danger" style="margin-top: 10px;">
                                {{$message}}
                            </div>
                            @enderror
                            @error('image.*')
                            <div class="text-danger" style="margin-top: 10px;">
                                {{$message}}
                            </div>
                            @enderror
                            <div id="image-preview-container" class="col-md-12" style="margin-top: 20px; display: flex; flex-wrap: wrap; gap: 20px; min-height: 50px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12 padding-0">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-body">
                            <div class="col-md-12">
                                <div class="col-md-3 padding-0">
                                    <h3>Название товара</h3>
                                    <div class="col-md-11 padding-0">
                                        <input class="form-control {{$errors->has('name') ? 'danger' : ''}}"
                                               type="text"
                                               name="name" id="name" value="{{old('name')}}">
                                        @error('name')
                                        <div class="text-danger" style="margin-top: 5px;">
                                            {{$message}}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 padding-0">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-body">
                            <h3>Артикул</h3>
                            <input class="form-control {{$errors->has('article') ? 'danger' : ''}}" type="text" name="article" id="article" maxlength="50"
                                   value="{{ old('article') }}">
                            @error('article')
                            <div class="text-danger" style="margin-top: 5px;">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 padding-0">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-body">
                            <h3>
                                Slug (уникальный идентификатор)
                                <span class="fa fa-question-circle" style="cursor: pointer; color: #337ab7;" data-toggle="tooltip" data-placement="right" title="Slug используется в URL. Только латинские буквы, цифры, дефис и подчёркивание."></span>
                            </h3>
                            <input type="text" class="form-control @error('slug') danger @enderror" name="slug" id="slug" value="{{old('slug')}}" placeholder="например: kashpo_krugloe">
                            <small class="text-muted" style="display: block; margin-top: 5px;">
                                <span class="fa fa-info-circle"></span> Если оставить поле пустым, slug будет автоматически сгенерирован из названия товара.
                            </small>
                            @error('slug')
                            <div class="text-danger" style="margin-top: 5px;">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Подключаем специфичную форму в зависимости от типа продукта --}}
            @include('includes.elitvid.admin.create_' . $productType . '_form')
            
            <div class="col-md-12 padding-0">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-body">
                            <div class="col-md-12">
                                <div class="col-md-3 padding-0">
                                    <h3>Meta Title</h3>
                                    <div class="col-md-11 padding-0">
                                        <input class="form-control {{$errors->has('meta_title') ? 'danger' : ''}}"
                                               type="text"
                                               name="meta_title" value="{{old('meta_title')}}">
                                        @error('meta_title')
                                        <div class="text-danger" style="margin-top: 5px;">
                                            {{$message}}
                                        </div>
                                        @enderror
                                    </div>
                            </div>
                                <div class="col-md-8 padding-0">
                                    <div class="col-md-12">
                                        <div class="col-md-8 padding-0">
                                            <h3>Meta Description</h3>
                                            <textarea name="meta_description" class="form-control {{$errors->has('meta_description') ? 'danger' : ''}}" style="width: 100%;" rows="10" type="text"
                                                      placeholder="Введите описание товара">{{old('meta_description')}}</textarea>
                                            @error('meta_description')
                                            <div class="text-danger" style="margin-top: 5px;">
                                                {{$message}}
                                            </div>
                                            @enderror
                        </div>
                    </div>
                </div>
            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12 padding-0">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-body">
                            <div class="col-md-12">
                                <div class="col-md-4 padding-0">
                            <h3>Сделать активным?</h3>
                            <div class="form-group">
                                <div class="col-md-10">
                                            <div class="col-md-1 padding-0">
                                                <input type="radio" name="active" value="1" {{ old('active') == 1 ? 'checked' : '' }}> Да
                                    </div>
                                            <div class="col-md-1 padding-0">
                                                <input type="radio" name="active" value="0" {{ old('active') == 0 ? 'checked' : '' }}> Нет
                                    </div>
                                </div>
                            </div>
                            @error('active')
                            <div class="text-danger" style="margin-top: 5px;">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
                </div>
            </div>
            
            <div class="col-md-12 padding-0">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-body">
                            <input type="submit" class="btn btn-success" value="Создать">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof $ !== 'undefined') {
                $('[data-toggle="tooltip"]').tooltip();
            }
            const nameInput = document.getElementById('name');
            const slugInput = document.getElementById('slug');
            if (nameInput && slugInput) {
                nameInput.addEventListener('blur', function() {
                    if (!slugInput.value.trim()) {
                        let slug = this.value.toLowerCase()
                            .replace(/[а-яё]/g, function(match) {
                                const map = { 'а':'a','б':'b','в':'v','г':'g','д':'d','е':'e','ё':'yo','ж':'zh','з':'z','и':'i','й':'y','к':'k','л':'l','м':'m','н':'n','о':'o','п':'p','р':'r','с':'s','т':'t','у':'u','ф':'f','х':'h','ц':'ts','ч':'ch','ш':'sh','щ':'sch','ъ':'','ы':'y','ь':'','э':'e','ю':'yu','я':'ya' };
                                return map[match] || '';
                            })
                            .replace(/[^a-z0-9]+/g, '-')
                            .replace(/^_+|_+$/g, '');
                        slugInput.value = slug;
                    }
                });
            }
        });
    </script>
    <script src="{{asset('/elitvid_assets/newDesign/newDesign/js/create_' . ($productType === 'urn' ? 'pot' : $productType) . '_product.js')}}?v={{ time() }}"></script>
@endsection
