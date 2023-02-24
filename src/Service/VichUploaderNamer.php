<?php

namespace App\Service;

use App\Entity\Photo;
use Symfony\Component\String\Slugger\SluggerInterface;
use Vich\UploaderBundle\Mapping\PropertyMapping;
use Vich\UploaderBundle\Naming\NamerInterface;

class VichUploaderNamer implements NamerInterface
{
    private SluggerInterface $slugger;

    public function __construct(SluggerInterface $slugger)
    {
        $this->slugger = $slugger;
    }

    public function name($object, PropertyMapping $mapping): string
    {
        /* @var $file UploadedFile */
        $file = $mapping->getFile($object);
        $clientOriginalName = $file->getClientOriginalName();

        switch (true) {
            case $object instanceof Photo && $object->getArtist():
                $fileName = implode('-', [$object->getArtist()->getFullName(), $object->getTitle()]);
                break;
            case $object instanceof Photo && $object->getWork():
                $fileName = implode('-', [$object->getWork()->getTitle(), $object->getTitle()]);
                break;
            default:
                $fileName = $clientOriginalName;
        }
        return $this->slugger->slug($object->getId() . '-' . $fileName) . '.' . $file->guessExtension();
    }
}