@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
url(route('dashboard.home')) => __('apps::dashboard.index.title'),
'' => __('user::dashboard.clients.routes.show'),
]])
@section('title', __('user::dashboard.clients.routes.show'))
@section('content')

    <div class="page-content-wrapper">
        <div class="row mt-2">
            <div class="col-lg-12 col-xl-12 grid-margin grid-margin-xl-0 stretch-card mb-3">
                <div class="card">
                    <div class="card-body">

                        
                        @can('edit_clients')
                        <div class="d-flex justify-content-between align-items-baseline mb-2">
                            <a href="{{route("dashboard.clients.edit", $model->id)}}" class="btn btn-success btn-xs" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                        </div>
                        @endcan
                        <div class="d-flex justify-content-between align-items-baseline mb-2">
                            <h6 class="card-title mb-0">{{__('user::dashboard.clients.general.name')}} : {{ $model->name ??
                                '' }}</h6>
                        </div>
                        <div class="d-flex flex-column">
                            <div class="w-100">
                                <div class="d-flex justify-content-between mb-2">
                                    <h6 class="fw-normal text-body mb-1">
                                        {{__('user::dashboard.clients.general.email')}} :
                                        {{ $model->email ?? '' }}
                                    </h6>
                                    <p class="text-muted tx-12">
                                        <br>
                                        {{__('user::dashboard.clients.datatable.created_at')}} : {{$model->created_at ?? '' }}
                                    
                                    </p>
                                </div>
                                <h6 class="fw-normal text-body mb-1">{{__('user::dashboard.clients.general.mobile')}} : {{
                                    $model->phone ?? '' }}
                                    </h6>
                                <h6 class="fw-normal text-body mb-1">
                                    {{__('user::dashboard.clients.datatable.level')}} : 
                                    {{ $model->level  }}
                                </h6>
                                <p class="text-muted tx-13 mt-3">{{__('user::dashboard.clients.general.status')}} :
                                    @if ($model->activation == 'active')
                                    <span class="badge badge-success"> {{__('apps::dashboard.datatable.active')}} </span>
                                    @else
                                    <span class="badge badge-danger"> {{__('apps::dashboard.datatable.unactive')}} </span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
    </div>

    {{-- orders counts today --}}
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <div class="row">
                        <div class="form-group">
                            <a class="btn btn-primary" href="{{route('dashboard.clients.show.add-course',$model->id)}}">
                                <i class="fa fa-plus"></i> {{__('Add course')}}
                            </a>
                        </div>
                    </div>
                    <hr>
                    
                    <h6 class="card-title">
                        <a href="{{ url(route('dashboard.courses.index')) }}" target="_blank" rel="noopener noreferrer">
                            @lang('courses::dashboard.courses.routes.index') -
                            <span id="ordersCount">( <span>{{count($courses) ?? 0}}</span> ) </span>
                            <i class=" text-danger mx-1" aria-hidden="true"></i>
                        </a>
                    </h6>
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-striped" id="ordertable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{__('courses::dashboard.courses.datatable.title')}}</th>
                                    <th>{{__('courses::dashboard.courses.datatable.doctor')}}</th>
                                    <th>{{__('Sale Code')}}</th>
                                    <th>{{__('courses::dashboard.courses.datatable.options')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="assigned_courses.length" v-for="course in assigned_courses">

                                    <td>@{{course.course}}</td>
                                    <td>@{{course.course_title}}</td>
                                    <td>@{{course.doctor}}</td>
                                    <td><span class="badge badge-success"> @{{course.code}} </span></td>
                                    <td>
                                        <a class="btn btn-success btn-xs" title="Edit" :href="getEditUrl(course.course)">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                               
                                <tr v-else>
                                    <td colspan="11" class="text-center text-danger">{{__('No data available to show')}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

@stop

@push('scripts')
<script src="/dashboard/plugins/vue@3.2.40/dist/vue.global.js" type="text/javascript"></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script>
  
    function openCourseModal(){
        $('#add_course').modal('show');
    }


    function alertMessage(type,message){

        toastr[type](message);
    }
  const { createApp } = Vue;

  createApp({
        data() {
            return {
                unassigned_courses: @json($unassigned_courses),
                assigned_courses: @json($courses),
                all_chapters: [],
                all_lessons: [],
                errors: null,
                selected_course: null,
                without_chapters: true,
                selected_lessons: [],
                submit_btn: false,
                editcourse: null,
                all_chapters_edits: [],
            };
        },
        methods: {
            getEditUrl(courseId){
                let url = "{{route('dashboard.clients.show.edit-course',[$model->id,':courseId'])}}";

                url = url.replace(':courseId', courseId);
                return url
            },
            selectCourse(){
                let selected_course = this.unassigned_courses.find(course => course.id == this.selected_course);
                this.all_chapters = selected_course ? selected_course.chapters : [];
            },
            selectAssignedCourse(id){
                
                this.editcourse = this.assigned_courses.find(course => course.id == id);
                this.all_chapters_edits = this.editcourse ? this.editcourse.chapters : [];
            },
            addPrice(){
                if(this.price){

                    this.package_prices.push({
                        id: this.id,
                        key: `${this.action}_${this.id}`,
                        action: this.action,
                        price: this.price,
                        offer_percentage: this.offer_percentage,
                        start_offer_date: this.start_offer_date,
                        end_offer_date: this.end_offer_date,
                        same_pricerenew_times: this.same_pricerenew_times,
                        subscribe_duration_desc: this.subscribe_duration_desc,
                        max_puse_days: this.max_puse_days,
                        days_count: this.days_count,
                    });

                    this.id ++;
                    this.clearInputs();
                }
            },
            removePriceItem(key){
                let item = this.package_prices.map((priceItem) => priceItem.key).indexOf(key);
                if (item || item == 0) {
                    this.package_prices.splice(item, 1);
                    return true;
                }

                return false;
            },
            clearInputs(){
                this.price = null;
                this.offer_percentage = null;
                this.start_offer_date = null;
                this.end_offer_date = null;
                this.same_pricerenew_times = null;
                this.max_puse_days = null;
                this.days_count = null;
                this.subscribe_duration_desc ={ };
            },
            submitForm(e){
                e.preventDefault();
                this.submit_btn = true;
                this.errors = null;

                axios.post("{{route('dashboard.courses.assign.course',$model->id)}}",{
                    course_id: this.selected_course,
                    without_chapters: this.without_chapters ? 1 : 0,
                    lessons: this.selected_lessons,
                }).then(response => {
                    this.errors = null;
                    this.assigned_courses = response.data.courses;
                    alertMessage('success', response.data.message);
                    this.submit_btn = false;

                }).catch(error => {

                    this.errors = error.response.data.errors;
                    this.submit_btn = false;
                    alertMessage('error', error.response.data.message);
                });
            },

            openEditModel(id){
                // e.preventDefault();
                this.submit_btn = true;
                this.errors = null;
                this.selectAssignedCourse(id);
                $('#edit_course').modal('show')
                // axios.post("{{route('dashboard.courses.assign.course',$model->id)}}",{
                //     course_id: this.selected_course,
                //     without_chapters: this.without_chapters ? 1 : 0,
                //     lessons: this.selected_lessons,
                // }).then(response => {
                //     this.errors = null;
                //     this.assigned_courses = response.data.courses;
                //     alertMessage('success', response.data.message);
                //     this.submit_btn = false;

                // }).catch(error => {

                //     this.errors = error.response.data.errors;
                //     this.submit_btn = false;
                //     alertMessage('error', error.response.data.message);
                // });
            }
        },
    }).mount('#app');
</script>
@endpush