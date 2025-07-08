 <!-- start-card info -->
 <div data-aos="fade-up" class="col  ">

	@if($section)
		<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif
    <div class="card   box-shadow border-0 rounded-4 ">
        <img src="{{getCustomValue($child,('img'),"/front/assets/imgs/card-news.png",true)}}" class="card-img-top p-3">

        <div class="card-body ">
            <p class="text-blue">
                {{getCustomValue($child,('title_'.locale()),"العنوان")}}
            </p>
            <p>
                {!! getCustomValue($child,('description_'.locale()),"التفاصيل") !!}
            </p>
            @if(getCustomValue($child,('url'), false) || !$child)
            <div class="text-center mt-4">
                <a href="{{getCustomValue($child,('url'), '#')}}" class="btn  solid-blue-btn ">  
                    {{getCustomValue($child,('btn_title_'.locale()), "اقرأ المزيد")}}
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
<!-- end-card  info -->