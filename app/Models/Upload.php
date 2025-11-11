<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Upload extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'stored_filename',
        'filepath',
        'file_size',
        'file_type',
        'description',
        'user_id'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function getFormattedFileSizeAttribute()
    {
        if ($this->file_size) {
            return $this->formatBytes($this->file_size);
        }
        return 'Unknown';
    }


    private function formatBytes($size, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }

        return round($size, $precision) . ' ' . $units[$i];
    }


    public function isImage()
    {
        $imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
        return in_array(strtolower($this->file_type), $imageTypes);
    }


    public function getFileIconAttribute()
    {
        $fileType = strtolower($this->file_type);

        if (in_array($fileType, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])) {
            return '🖼️';
        } elseif ($fileType === 'pdf') {
            return '📄';
        } elseif (in_array($fileType, ['doc', 'docx'])) {
            return '📝';
        } elseif (in_array($fileType, ['zip', 'rar'])) {
            return '🗜️';
        } elseif ($fileType === 'txt') {
            return '📋';
        } else {
            return '📁';
        }
    }
}
