<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
     protected $fillable = ['title','description','file_name','file_path','file_type','file_size','category_id',
     'department_id','upload_by','access_level','download_count'];


     protected $casts = [
        'file_size' => 'integer',
        'download_count' => 'integer',
    ];


    public function user()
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
    
    public function scopeAccessibleBy($query, User $user)
{
    return $query->where(function($q) use ($user) {
        $q->where('access_level', 'public')
          ->orWhere(function($subQ) use ($user) {
              $subQ->where('access_level', 'department')
                   ->where('department_id', $user->department_id);
          })
          ->orWhere(function($subQ) use ($user) {
              $subQ->where('access_level', 'private')
                   ->where('uploaded_by', $user->id);
          });
    });
}
}
