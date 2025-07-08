<div class="container about-accordion ">
    <h2 class="fw-bold text-blue"> {{ getCustomValue($section, 'title_' . locale(), 'العنوان') }}</h2>
        <div class="accordion-item">
			@include("apps::dashboard.components.sections.children-builder",['childName' => 'about-accordion-item'])

        </div>
    </div>
