<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OJTKitReceipt extends Model
{
    protected $table = 'ojt_kit_receipts';
    protected $fillable = ['student_id', 'payment_date', 'file_path', 'status', 'approved_by'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function approvedByFaculty()
    {
        return $this->belongsTo(Faculty::class, 'approved_by');
    }
}
