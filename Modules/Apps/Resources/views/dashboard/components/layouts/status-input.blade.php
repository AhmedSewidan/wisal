
<div class="col mb-3 form-group " id="{{$name}}_wrap">
  <label for="{{$name}}" class="form-label">{{$title}}</label>
  
  <label class="switch switch-success">
         <input name="{{$name}}" data-name="{{$name}}" type="checkbox" class="switch-input" {{$checked}} />
         <span class="switch-toggle-slider">
         <span class="switch-on">
         <i class="bx bx-check"></i>
         </span>
         <span class="switch-off">
         <i class="bx bx-x"></i>
         </span>
         </span>
  </label>
  <span class="help-block"></span>
</div>