
{!! field()->text('name',__('user::dashboard.users.create.form.name')) !!}
{!! field()->text('email',__('user::dashboard.users.create.form.email')) !!}
{!! field()->text('mobile',__('user::dashboard.users.create.form.mobile')) !!}
{!! field()->password('password',__('user::dashboard.users.create.form.password')) !!}
{!! field()->password('confirm_password',__('user::dashboard.users.create.form.confirm_password')) !!}

<br><hr><br>
@php
     $roles  = (new Modules\Authorization\Repositories\Dashboard\RoleRepository)->getAllAdminsRoles('id','asc');
@endphp
<div class="form-group row">
       <label class="col-md-2">
           {{__('user::dashboard.admins.update.form.roles')}}
       </label>
       <div class="col-md-9">
           <div class="mt-checkbox-list">
               @foreach ($roles as $role)
                   <label class="mt-checkbox">
                       <input type="checkbox" name="roles[]"
                              value="{{$role->name}}" {{ $model->roles?->contains($role->id) ? 'checked=""' : ''}}>
                       {{$role->display_name}}
                       <span></span>
                   </label>
               @endforeach
           </div>
       </div>
</div>

@if ($model && $model->trashed())
       <x-status-input :name="'trash_restore'" :title="__('page::dashboard.pages.form.restore')"/>
@endif