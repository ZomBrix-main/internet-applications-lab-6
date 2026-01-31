<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;
    protected $table = 'comments';
    public $timestamps = true;
    protected $fillable = ['id_author', 'id_post', 'content'];
    
    public function author()
    {
        return $this->belongsTo(Author::class, 'id_author');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'id_post');
    }
}
