<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    //
use HasFactory;

 protected $fillable=['user_id','room_id','start_date','end_date','number_guests'];

    
 public function user(){

 return this->belongto(user::class);


 }
 public function room(){

 return this->belongto(room::class);

 
 }




}
