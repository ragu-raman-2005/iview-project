<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Master extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'masters';
    protected $fillable = [
        'master_for',
        'file_needs',
        'master_value',
        'text_needs',
        'check_box_for',
        'checkbox_value1',
        'checkbox_value2',
    ];
}
