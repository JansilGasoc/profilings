<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Purok1AMember;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Purok1A extends Model
{

    protected $table = 'purok1_a_s';



    protected $fillable = [
        'house_hold_no',
        'date_of_visit',
        'type_of_water_source',
        'type_of_facility',
        'back_yard_garden',
        'mrf',

        'name_of_members',
        'relationship_to_head',
        'date_of_birth',
        'age',
        'sex',
        'civil_status',
        'occupation',
        'educational_attainment',
        'ethnicity',
        'religion',
        'f4ps',
        'f4ps_no',
        'philhealth_category',
        'philhealth_no',
        'medical_history',
        'family_planning_method_used',
        'f_p_status_date_started',
    ];
}
