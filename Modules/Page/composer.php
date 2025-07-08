<?php

view()->composer([
    'setting::dashboard.index',
    'setting::dashboard.tabs.other',
], \Modules\Page\ViewComposers\Dashboard\PageComposer::class);
