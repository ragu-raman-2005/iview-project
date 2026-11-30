<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Checklist extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'checklists';
    protected $fillable = [
        'master_id',
        'invoice_id',
        'checkbox_for',
        'checkbox_label',
        'checkbox_value',
    ];
}
