
<div data-aos="zoom-in" data-aos-duration="750"
class=" col-10 col-md-6 col-lg-5 mb-5 circle-hover position-relative">

@if($section)
<x-section-options :page="$page" :section="$child" :isChild="true"/>
@endif
<p class="position-absolute img-book img-book-2 text-white fs-5 "> {{getCustomValue($child,('title_'.locale()),"العنوان")}} </p>
<img class="img-fluid" src="{{getCustomValue($child,('img'),"/front/assets/imgs/about-book2.png",true)}}" alt="">
</div>