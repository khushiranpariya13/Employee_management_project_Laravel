<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Employee extends Model { protected $fillable=['employee_code','name','email','phone','department_id','designation','salary','joining_date','status']; protected $casts=['joining_date'=>'date','salary'=>'decimal:2']; public function department(){return $this->belongsTo(Department::class);} public function attendances(){return $this->hasMany(Attendance::class);} public function leaves(){return $this->hasMany(Leave::class);} }
