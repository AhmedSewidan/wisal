<div class="new-news">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class=" d-flex flex-wrap justify-content-center justify-content-md-start">
                    @include('apps::dashboard.components.sections.children-builder', [
                        'childName' => 'new-news-item',
                    ])
                </div>
            </div>
            {{-- <div class="col-10 col-lg-3  text-start text-blue">
                <p class="fw-semibold">{{ getCustomValue($section, 'title_' . locale(), 'اخر الأخبار') }} </p>
            
                @include('apps::dashboard.components.sections.children-builder', [
                    'childName' => 'news-side-item',
                ])
            </div> --}}
        </div>
    </div>
</div>
