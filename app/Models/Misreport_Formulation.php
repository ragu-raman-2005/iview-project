<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Misreport_Formulation extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'mis_report_formulation';
    protected $fillable = [
        '*'
    ];
}
