<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable { use HasApiTokens, Notifiable; protected $fillable=['name','full_name','uuid','email','phone','password','password_hash','status','role','last_login_at']; protected $hidden=['password','password_hash','remember_token']; protected $casts=['email_verified_at'=>'datetime','last_login_at'=>'datetime']; }
