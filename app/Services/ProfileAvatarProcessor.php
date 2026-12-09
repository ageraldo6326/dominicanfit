<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ProfileAvatarProcessor
{
    private const MAX_FILE_SIZE = 2_097_152;

    /**
     * Resize and compress an uploaded image into a public JPEG avatar.
     */
    public function store(UploadedFile $file): string
    {
        $source = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));

        if ($source === false) {
            throw new RuntimeException('The uploaded image could not be read.');
        }

        $temporaryPath = null;
        $canvas = null;

        foreach ([1600, 1200, 1000, 800] as $maxDimension) {
            $canvas = $this->resize($source, $maxDimension);

            foreach ([85, 75, 65, 55, 45, 35, 25] as $quality) {
                $candidatePath = tempnam(sys_get_temp_dir(), 'df-avatar-');

                if ($candidatePath === false || ! imagejpeg($canvas, $candidatePath, $quality)) {
                    if ($candidatePath !== false) {
                        @unlink($candidatePath);
                    }

                    continue;
                }

                if (filesize($candidatePath) <= self::MAX_FILE_SIZE) {
                    $temporaryPath = $candidatePath;

                    break 2;
                }

                @unlink($candidatePath);
            }

            imagedestroy($canvas);
            $canvas = null;
        }

        imagedestroy($source);

        if ($temporaryPath === null || $canvas === null) {
            throw new RuntimeException('The uploaded image could not be compressed below the size limit.');
        }

        $path = 'avatars/'.Str::uuid().'.jpg';
        Storage::disk('public')->put($path, file_get_contents($temporaryPath));
        @unlink($temporaryPath);
        imagedestroy($canvas);

        return $path;
    }

    private function resize(\GdImage $source, int $maxDimension): \GdImage
    {
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $scale = min(1, $maxDimension / max($sourceWidth, $sourceHeight));
        $width = max(1, (int) round($sourceWidth * $scale));
        $height = max(1, (int) round($sourceHeight * $scale));
        $canvas = imagecreatetruecolor($width, $height);
        $background = imagecolorallocate($canvas, 255, 255, 255);

        imagefill($canvas, 0, 0, $background);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

        return $canvas;
    }
}
