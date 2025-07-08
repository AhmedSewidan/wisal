<?php

namespace Modules\Apps\Routes\frontend;
class VueRoutes{
     const ROUTES = [
          '/',
          'categories/{categoryId?}',
          'courses/{categoryId?}',
          'courses/{categoryId?}/show',
          'login',
          'register',
     ];
}
