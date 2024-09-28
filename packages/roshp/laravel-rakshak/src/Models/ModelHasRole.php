<?php

namespace Roshp\LaravelRakshak\Models;

use Illuminate\Database\Eloquent\Relations\MorphPivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModelHasRole extends MorphPivot
{
    use SoftDeletes;

    protected $table = 'model_has_roles';

    
    protected $guarded = ['id'];

    protected $guard_name = 'web';
}
