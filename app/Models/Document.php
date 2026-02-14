<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
     protected $fillable = ['title','description','file_name','file_path','file_type','file_size','storage_disk','category_id',
     'department_id','uploaded_by','access_level','download_count'];


     protected $casts = [
        'file_size' => 'integer',
        'download_count' => 'integer',
    ];


    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    
}
