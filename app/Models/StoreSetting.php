<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StoreSetting extends Model {
 protected $table='store_settings'; public $timestamps=false;
 protected $fillable=['id','pickup_address','pickup_instructions','updated_at'];
 protected $casts=['updated_at'=>'datetime'];
 public static function current(): self { return static::firstOrCreate(['id'=>1],['pickup_address'=>'Адрес самовывоза будет указан администратором']); }
}
