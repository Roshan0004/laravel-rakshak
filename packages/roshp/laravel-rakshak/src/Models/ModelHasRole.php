<?php

namespace Roshp\LaravelRakshak\Models;

use Illuminate\Database\Eloquent\Relations\MorphPivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModelHasRole extends MorphPivot
{
    use SoftDeletes;

    protected $table = 'model_has_roles';

    // Define the fillable attributes if necessary
    protected $fillable = ['role_id', 'model_type', 'model_id'];
}
