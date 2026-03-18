<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DTRRecord extends Model
{
    use HasFactory;

    protected $table = 'dtr_records';

    protected $fillable = ['student_id', 'date_worked', 'hours_rendered', 'file_path'];

    protected $casts = ['date_worked' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
}
