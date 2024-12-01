<?php

namespace App\Models\Traits;

trait OverridesConnectionWhenTesting
{
    public function initializeOverridesConnectionWhenTesting()
    {
        if (app()->runningUnitTests()) {
            $this->setConnection(null);
        }
    }
}
