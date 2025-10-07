<?php

namespace App\Helpers;
//use Storage;
use Illuminate\Support\Facades\Storage;

class StorageMedia
{

    public static function upload($file, $folder)
    {
        $file_extension = $file->getClientOriginalExtension();
        $originalName = trim(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $filename = substr($originalName, 0, 50) . '-' . \Str::random(5) . '-' . time() . '.' . $file_extension;
        //Storage::put($folder . $filename);
        if (!Storage::exists($folder)) {
            Storage::makeDirectory($folder);
        }
        Storage::put($folder . $filename, (string) file_get_contents($file), 'public');
        return array('filename' => $filename);
    }
}
