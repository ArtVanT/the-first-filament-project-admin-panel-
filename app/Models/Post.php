<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //
    use HasFactory;
    protected $fillable = [ 'title', 'content', 'file'];

    public function getStatusAttribute()
    {
        if (is_null($this->published_at)) {
            return 'Draft';
        }

        if ($this->published_at > now()) {
            return 'Scheduled';
        }

        return 'Published';
    }
}
