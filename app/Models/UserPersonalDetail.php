<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Attribute;

class UserPersonalDetail extends Model
{
    use HasFactory;
    protected $casts = [
        'data' => 'array'
    ];
    protected $fillable = [
       'data'
    ]; 

    /**
     * Get the user's personal data.
     *
     * This attribute handles automatic serialization and deserialization of JSON data.
     * When retrieving the data, it decodes the JSON string into an associative array.
     * When setting the data, it encodes the array back into a JSON string for storage.
     *
     * @return Attribute An attribute instance with get/set callbacks for JSON handling
     */
    protected function data(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => json_decode($value, true),
            set: fn ($value) => json_encode($value),
        );
    } 
}
