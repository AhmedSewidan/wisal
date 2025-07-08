<?php

namespace Modules\Apps\Traits;

use Livewire\Attributes\On;
use Spatie\Permission\Models\Permission;

trait HasPermissions
{
    public $user;

    public function mountHasPermissions()
    {
        $this->user = request()->user();
    }

    #[On('refresh-permissions')]
    public function refreshPermissions()
    {
        if ($this->user) {
            $this->user->load('roles.permissions');
        }
    
        app(Permission::class)->forgetCachedPermissions();
    }

    public function hydrate()
    {
        $this->refreshPermissions();
    }
}
