<?php

namespace App\Filament\Support;

use Filament\Forms\Components\FileUpload;

class PhotoUpload
{
    /** A photo field that shrinks large phone photos before upload. */
    public static function make(string $name): FileUpload
    {
        return FileUpload::make($name)
            ->disk('images')
            ->directory('uploads')
            ->visibility('public')
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(10240)
            ->imageEditor()
            ->automaticallyResizeImagesMode('contain')
            ->automaticallyResizeImagesToWidth('1800')
            ->automaticallyResizeImagesToHeight('1800')
            ->imageResizeUpscale(false)
            ->helperText('JPG, PNG or WebP, up to 10 MB. Wide (landscape) photos look best.');
    }
}
