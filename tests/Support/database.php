<?php

/** Configure this module's disposable database using the shared strict safety policy. */

use JohnIt\Bc\DevTools\Testing\TestDatabase;

return TestDatabase::configuration('bc_ui_runtime_testing');
