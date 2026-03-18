<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentDocument extends Model
{
    use HasFactory;

    protected $table = 'student_documents';

    protected $fillable = [
        'student_id', 'document_type_id', 'file_path',
        'status', 'locked', 'validated_by',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function documentType() { return $this->belongsTo(DocumentType::class); }
    public function validator() { return $this->belongsTo(Faculty::class, 'validated_by'); }
}
