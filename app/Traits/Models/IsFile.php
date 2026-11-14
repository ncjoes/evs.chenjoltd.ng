<?php
declare(strict_types=1);

namespace App\Traits\Models;

use Illuminate\Support\Facades\Storage;

trait IsFile
{
    /**
     * @param $hash
     *
     * @return mixed
     */
    public static function findByHash($hash)
    {
        return self::where('hash', $hash);
    }

    /**
     * @param $type
     *
     * @return array|mixed
     */
    public static function extensions($type)
    {
        $extensions = [
            'photo' => ['jpg'],
            'video' => ['mp4'],
        ];

        if (array_key_exists($type, $extensions)) {
            return $extensions[ $type ];
        }

        return [];
    }

    /**
     * @return void
     */
    public function cleanUp()
    {
        if ($this->isOnLd()) {
            Storage::delete($this->path);
        }
    }

    /**
     * @return mixed
     */
    public function isOnLD()
    {
        return Storage::disk('local')->exists($this->path);
    }

    public function copyToLD()
    {
        //dd($this->path);
        if (!$this->isOnLD()) {
            Storage::disk('local')->put($this->path, Storage::get($this->path));
        }
    }

    public function __destruct()
    {
        if (config('filesystems.default') != 'local') {
            Storage::disk('local')->delete($this->path);
        }
    }

    public function url()
    {
        return Storage::url($this->path);
    }

    public function basename($with_ext = true)
    {
        $basename = basename($this->path);

        return $with_ext ? $basename : str_replace('.'.$this->extension(), '', $basename);
    }

    /**
     * @return mixed
     */
    public function extension()
    {
        return explode('.', basename($this->path))[1];
    }

    public function hardDelete()
    {
        $this->cleanUp();
        $this->forceDelete();
    }
}