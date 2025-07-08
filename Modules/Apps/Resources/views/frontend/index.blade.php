@extends('apps::frontend.layout.main')
@section('content')
<section
                    class="elementor-section elementor-top-section elementor-element elementor-element-cd0df01 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                    data-id="cd0df01"
                    data-element_type="section" style="margin-top: 5rem;"
                  >
                    <div
                      class="elementor-container elementor-column-gap-default"
                    >
                      <div
                        class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-f14b138"
                        data-id="f14b138"
                        data-element_type="column"
                      >
                        <div
                          class="elementor-widget-wrap elementor-element-populated"
                        >
                          <div
                            class="elementor-element elementor-element-fd4de50 elementor-widget elementor-widget-heading"
                            data-id="fd4de50"
                            data-element_type="widget"
                            data-widget_type="heading.default"
                          >
                            <div class="elementor-widget-container">
                              <h2
                                class="elementor-heading-title elementor-size-default"
                              >
                                <b>@lang("Book a Service") </b>
                              </h2>
                            </div>
                            @inject("branches","Modules\Catalog\Entities\Branch")

                            <div class=" booking_form">
                              
                              {!! field('front_no_label')->select(
                                'branch_id',
                                __('Choose Branch'),
                                $branches->get()->pluck('address_title','id')->toArray(),null,[
                                  'onchange' => "ChangeBranch(this)",
                                  'class' => 'form-control'
                                ]) !!}
                            
                              <div class="row services_container justify-content-center">

                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </section>

@stop

@push('scripts')
<script>   
  function ChangeBranch(branch){
    const div = document.querySelector(".services_container");
    div.innerHTML = '<span class="loader"></span>';
    
    axios.get("{{route('frontend.branches.services')}}?branch="+$(branch).val())
    .then(function (response) {
      div.innerHTML = response.data.services;
      $('.select2').select2();

      new AirDatepicker('#AirDatepicker', {
              inline: true,
            position: 'center',
            language: 'en',
          })
      
    })
    .catch(function (error) {
      div.innerHTML = `
        <div class="alert alert-danger" role="alert">
          @lang("No services avilable now !")
        </div>`;
    })
    .finally(function () {
      // always executed
    });
  }


  // Toggle card selection
  function toggleSelection(card) {
      card.classList.toggle('selected');
  }

  // Submit selected services
  function submitSelectedServices() {
      const selectedCards = document.querySelectorAll('.card.selected');
      const selectedIds = Array.from(selectedCards).map(card => card.getAttribute('data-id'));

      axios.post('YOUR_BACKEND_URL', { serviceIds: selectedIds })
          .then(response => {
              alert('Services booked successfully!');
          })
          .catch(error => {
              console.error('There was an error booking the services!', error);
          });
  }
</script>
@endpush