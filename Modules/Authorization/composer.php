<?php

// Dashboard ViewComposr
view()->composer([
  'user::dashboard.admins.create-fields',
], \Modules\Authorization\ViewComposers\Dashboard\AdminRolesComposer::class);
