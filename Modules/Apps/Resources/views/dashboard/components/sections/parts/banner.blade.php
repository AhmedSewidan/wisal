
@php
    $height =(float)getCustomValue($section,('height'),260);
    $height = $height == 0 ? 260 : $height
@endphp

    <!-- start hero section  -->
    <div class="hero-section position-relative bg-light"
        style="
            background-image: url('{{getCustomValue($section,'img',"/front/assets/imgs/book-bg.png",true)}}');
            height: {{$height}}px;
    ">
        <div class="overlay position-absolute" 
        style="background-color: {{getCustomValue($section,'background_color',"rgba(1, 97, 151, 0.75)")}}"></div>
        <div class="container-fluid text-center  ">

            <h1 class="text-white"
            style="transform: translateY({{($height / 2.6)}}px);">{{getCustomValue($section,('title_'.locale()),"العنوان")}}</h1>
        </div>
    </div>
    <!--end hero section  -->