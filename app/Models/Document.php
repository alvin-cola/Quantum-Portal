<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;

class Document extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'type', 'description', 'path', 'original_name', 'size'];

    /** Public URL on the S3 website bucket (or local disk in development). */
    public function url(): string
    {
        $disk = Storage::disk(config('portal.resources_disk'));

        return config('portal.resources_disk') === 'local'
            ? route('documents.download', $this)
            : $disk->url($this->path);
    }

    public function humanSize(): string
    {
        return Number::fileSize($this->size, precision: 1);
    }

    public function extension(): string
    {
        return strtoupper(pathinfo($this->original_name, PATHINFO_EXTENSION) ?: 'FILE');
    }
}
