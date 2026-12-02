<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobCost extends Model
{
    protected $table = 'job_costs';

    protected $fillable = ['job', 'labor', 'materials', 'quoted'];

    protected $casts = ['labor' => 'decimal:2', 'materials' => 'decimal:2', 'quoted' => 'decimal:2'];
}
