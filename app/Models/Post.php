<?php

namespace App\Models;

// use Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Post extends Model
{
    use HasFactory;

    // protected $fillable = [
    //     'title', 'content', 'thumbnail', 'category_id'
    // ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function user(){
        // user_id
        return $this->belongsTo(User::class);

        // author_id
        // return $this->belongsTo(Category::class , 'author_id');
    }

    public function tags(){
         return $this->belongsToMany(Tag::class);
    }

    public function image():Attribute{
        return Attribute::make(
            get:fn($value) => asset('storage/'.$this->thumbnail),
        );
    }

    public function displayData(){
        return $this->created_at->format('F d, Y');
    }
}
