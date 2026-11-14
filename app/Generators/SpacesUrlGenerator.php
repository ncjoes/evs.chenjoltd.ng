<?php
declare(strict_types=1);

namespace App\Generators;

use DateTimeInterface;
use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Filesystem\FilesystemManager;
use Spatie\MediaLibrary\UrlGenerator\BaseUrlGenerator;

/**
 * Class SpacesUrlGenerator
 * @package App\Generators
 */
class SpacesUrlGenerator extends BaseUrlGenerator
{
    /** @var FilesystemManager */
    protected $filesystemManager;

    public function __construct(Config $config, FilesystemManager $filesystemManager)
    {
        $this->filesystemManager = $filesystemManager;

        parent::__construct($config);
    }

    /**
     * Get the url for a media item.
     *
     * @return string
     */
    public function getUrl(): string
    {
        $url = $this->getPathRelativeToRoot();

        $root = config('filesystems.disks.' . $this->media->disk . '.root');
        if ($root) {
            $url = $root . '/' . $url;
        }

        $url = $this->rawUrlEncodeFilename($url);

        $url = $this->versionUrl($url);

        return config('medialibrary.spaces.domain') . '/' . $url;
    }

    /**
     * Get the temporary url for a media item.
     *
     * @param DateTimeInterface $expiration
     * @param array $options
     *
     * @return string
     */
    public function getTemporaryUrl(DateTimeInterface $expiration, array $options = []): string
    {
        return $this
            ->filesystemManager
            ->disk($this->media->disk)
            ->temporaryUrl($this->getPath(), $expiration, $options);
    }

    /**
     * Get the url for the profile of a media item.
     *
     * @return string
     */
    public function getPath(): string
    {
        return $this->getPathRelativeToRoot();
    }

    /**
     * Get the url to the directory containing responsive images.
     *
     * @return string
     */
    public function getResponsiveImagesDirectoryUrl(): string
    {
        $url = $this->pathGenerator->getPathForResponsiveImages($this->media);
        if ($root = config('filesystems.disks.' . $this->media->disk . '.root')) {
            $url = $root . '/' . $url;
        }

        return config('medialibrary.spaces.domain') . '/' . $url;
    }
}
