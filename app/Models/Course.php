<?php

namespace App\Models;
 use Illuminate\Database\Eloquent\Model;
 use Illuminate\Database\Eloquent\Casts\Attribute;
 class Course extends Model {
     protected $fillable = ['name', 'description', 'duration', 'fee', 'difficulty', 'is_active'];
     protected function casts(): array { return ['fee' => 'decimal:2', 'is_active' => 'boolean', 'duration' => 'integer']; }


 public function user() { return $this->belongsTo(User::class); }
}
