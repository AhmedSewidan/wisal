@php
 $permissions = (new Modules\Authorization\Repositories\Dashboard\PermissionRepository)->getAll('category');
@endphp

@include('apps::dashboard.components.langNavTabs')

<div class="tab-content">

    @foreach (config('laravellocalization.supportedLocales') as $code => $lang)
        <div class="tab-pane fade show {{ ($code == locale()) ? 'active' : '' }}" id="first_{{$code}}" role="tabpanel"
        aria-labelledby="first_{{$code}}-line-tab">
            <div class="row">
                <div class="col-lg-12">
                    {!! field()->text('display_name['.$code.']',
                    __('authorization::dashboard.roles.form.key').'-'.$code ,
                        $model ? $model->getTranslation('display_name',$code) : null,
                            ['data-name' => 'display_name.'.$code]
                        ) !!}
                </div>
            </div>
        </div>
    @endforeach
</div>

   <div class="form-group">
       <label class="col-md-12">
           {{ __('authorization::dashboard.roles.form.permissions') }}
               
           <div class="card-header text-center">
               <label class="mt-checkbox" >
                   <input type="checkbox" class="permission-group-all">
                   <strong>
                       {{__('apps::dashboard.buttons.select_all')}}
                   </strong>
                   <span></span>
               </label>
           </div>
       </label>
       <div class="col-md-12">
           <div class="row mt-checkbox-list">
               @foreach ($permissions->groupBy('category') as $key => $perm)

                  
               @php $classKey = $loop->index; @endphp
               <div class="col-lg-6">
                   <div class="grid-margin stretch-card" style="margin-bottom: 17px;">
                       <div class="card">
                           <div class="card-header text-center">
                               <label class="mt-checkbox" >
                                   <input type="checkbox" class="children permission-group" value="{{$classKey}}">
                                   <strong>{{$key}}</strong>
                                   <span></span>
                               </label>
                           </div>
                           <div class="card-body d-flex flex-column align-items-center p-1">
                               <ul class="row" style="list-style-type:none">

                                   @foreach($perm as $permission)
                                   
                                       <li  style="list-style-type:none">
                                           <label class="mt-checkbox" style="margin: 0px 10px;">
                                               <input type="checkbox" class="children child{{$classKey}}"
                                                   name="permission[]"
                                                   value="{{$permission->id}}">
                                               {{ $permission->display_name }}
                                               <span></span>
                                           </label>
                                       </li>
                                   @endforeach
                               </ul>
                           </div>
                       </div>
                   </div>
               </div>
               @endforeach
           </div>
           <div class="help-block"></div>
       </div>
   </div>
</div>

@push('scripts')
    <script>
        $(document).ready(
            function () {
                $(".permission-group").click(function () {
                    console.log($(this).val());
                    $('.child'+$(this).val()).prop('checked', this.checked);
                });
                $(".permission-group-all").click(function () {
                    $('.children').prop('checked', this.checked);
                });
            }
        );
    </script>
@endpush
