@if($pageContent && $pageContent->category_description)
    <section class="description">
        <div class="text editor-html">
            {!! $pageContent->category_description !!}
        </div>
    </section>
@endif
