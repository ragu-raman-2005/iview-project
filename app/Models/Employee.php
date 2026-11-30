<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Employee extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'employees';
    protected $fillable = [
        'emp_id',
        'employee_name',
        'employee_phone',
        'employee_email',
        'department',
        'status',
    ];
}
