<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    protected $fillable = ['slug','title_fa','title_en','desc_fa','desc_en','image','icon','order','is_active'];
    public function rfqs() { return $this->hasMany(Rfq::class); }
    public function title() { return app()->getLocale() === 'fa' ? $this->title_fa : $this->title_en; }
    public function desc() { return app()->getLocale() === 'fa' ? $this->desc_fa : $this->desc_en; }
}
