<?php
declare(strict_types=1);

namespace App\Traits\Controllers;

use App\Interfaces\HasMedia;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Trait ManageMedia
 * @package App\Traits\Controllers
 */
trait ManageMedia
{
    /**
     * @param Request $request
     * @param HasMedia $model
     * @return array[]
     */
    public function doUploadMedia(Request $request, HasMedia $model): array
    {
        $files = [];
        /**
         * @var UploadedFile $uploadedFile
         */
        foreach ($request->file('files') as $uploadedFile) {
            try {
                DB::transaction(function () use ($model, &$files, $uploadedFile) {
                    if ($uploadedFile->isValid()) {
                        $media = $model->addMedia($uploadedFile)->sanitizingFileName(function ($filename) use ($uploadedFile) {
                            $ext = $uploadedFile->getClientOriginalExtension();

                            return strtolower(Str::slug(Str::replaceLast($ext, '', $filename))) . '.' . $ext;
                        })->withResponsiveImages()->toMediaCollection();

                        $files[] = [
                            'name'         => $media->name.'.'.$media->extension,
                            'size'         => $media->size,
                            'url'          => $u = $media->getFullUrl(),
                            'thumbnailUrl' => $u,
                            'deleteUrl'    => $model->getMediaDeleteUrl($media),
                            'deleteType'   => 'DELETE',
                        ];
                    } else {
                        $files[] = [
                            'name'  => $uploadedFile->getFilename(),
                            'size'  => $uploadedFile->getSize(),
                            'error' => 'Invalid File',
                        ];
                    }
                });
            }
            catch (Exception $exception) {
                report($exception);

                $files[] = [
                    'name'  => $uploadedFile->getFilename(),
                    //'size'  => $uploadedFile->getSize(),
                    'error' => $exception->getMessage(),
                ];
            }
        }

        return ['files' => $files];
    }

}